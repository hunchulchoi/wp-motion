# devfor.link 배포 (wp-demo.devfor.link)

Portainer Git 스택으로 배포하는 설정. 워드프레스(apache) 이미지에 `morrow` 테마를 싣고, 외부 MariaDB에 연결한다.

## 구성

- `Dockerfile` — `wordpress:php8.4-apache` 베이스. `wordpress:cli` 이미지에서 `wp` 바이너리를 복사하고,
  테마를 `/usr/src/wordpress/wp-content/`에, 엔트리포인트/시드를 `/usr/local`에 넣는다.
- `docker/wp-init.sh` — PID1 래퍼. `docker-entrypoint.sh apache2-foreground`를 백그라운드로 띄운 뒤
  PHP mysqli로 DB 준비를 기다리고 `wp core install`(최초 1회) → 옵션/퍼머링크(`/%postname%/`)
  → `morrow` 테마 활성화 → `morrow-seed.php` 시드 → `wp rewrite flush` 순으로 자동 설정한다.
  재생성 시 이미 설치된 DB면 install은 건너뛰고 시드만 재적용한다(슬러그 기준 upsert).
- `docker/morrow-seed.php` — 페이지(Home/About/Contact), `work` CPT 3건, `insight` CPT 글 3건,
  앞 페이지 옵션을 만들고 기본 설치 콘텐츠(Hello world 등)를 지운다.
- `docker/morrow-languages.php` — Polylang 설정(ko 기본, en은 `/en/` 접두어)과 EN 번역
  페이지·Works·인사이트·분류 용어 시드. Polylang 플러그인은 Dockerfile에서 다운로드해 베이크한다.
- `docker-compose.yml` — `app` 서비스 1개(빌드 이미지, :80). Traefik 라우터 `wp-demo` →
  `Host(wp-demo.devfor.link)`, web+websecure, Let's Encrypt. 미들웨어 `crowdsec-bouncer@file`,
  `global-ratelimit@file`, `sablier-wp-demo@file`. Sablier 그룹 `wp-demo`.
- 외부 네트워크: `traefik_default` + `mariadb_default`(공용 MariaDB가 있는 네트워크).
  `DB_HOST`는 `dev.devfor.link`(테일스케일)로도 닿지만, 같은 도커 네트워크에 붙여 두어
  호스트 라우팅이 안 될 때도 DB에 연결된다.
- 영구 볼륨 없음 — 컨테이너 재생성 시 WP 파일은 이미지에서 새로 복사되고, DB만 공용 MariaDB에 남는다.
  관리자가 올린 업로드 파일은 재배포 시 사라지므로 데모에서는 시드 콘텐츠만 사용한다.

## 필요한 스택 Env

| 키 | 용도 |
| --- | --- |
| `DB_HOST` `DB_PORT` `DB_NAME` `DB_USER` `DB_PASSWORD` | 공용 MariaDB 접속 (`WORDPRESS_DB_*`로 매핑) |
| `WP_ADMIN_USER` `WP_ADMIN_PASSWORD` `WP_ADMIN_EMAIL` | 최초 설치 시 생성될 관리자 계정 (필수) |
| `WP_TITLE` `WP_DEMO_HOST` `TRAEFIK_NETWORK` `MARIADB_NETWORK` `TRAEFIK_CERTRESOLVER` | 선택. 기본값은 compose 참고 |

주의: `WP_ADMIN_PASSWORD`가 없으면 최초 설치 시 랜덤 비밀번호를 생성해 `/root/wp-admin-pass.txt`와
로그에 남긴다(`docker exec wp-motion-app-1 cat /root/wp-admin-pass.txt`). 스택 Env에 명시하는 것을 권장.
설치가 끝난 뒤 비밀번호를 바꿔도 관리자 비밀번호는 바뀌지 않는다(최초 install에만 사용).

## Portainer

- 스택: `wp-motion` (id 18), endpoint `local` (id 3)
- Git: `https://forgejo.dgst.me/choihunchul/wp-motion`, ref `refs/heads/main`,
  compose path `docker-compose.yml`
- AutoUpdate: webhook `750397a3-5541-4839-85eb-31ba46999dce`,
  `ForceUpdate=true`, `ForcePullImage=true`

## CD — 태그 push 시 자동 리빌드

```
git push origin main                  # main에 새 커밋 (이것만으론 배포 안 됨)
git tag vX.Y.Z && git push origin vX.Y.Z
  → Forgejo repo webhook (id 15, events=push, branch_filter=`refs/tags/*`)
  → POST https://portainer.devfor.link/api/stacks/webhooks/<uuid>
  → Portainer stack 18 auto-update: git pull + build + redeploy
```

- 스택은 `refs/heads/main`을 추적한다. 태그 push는 트리거일 뿐이며
  실제 배포 대상은 항상 main HEAD이다. main push 후 태그를 붙이는 순서가 자연스럽다.
- `ForceUpdate=true`이므로 이미 배포된 커밋에 태그만 붙여도 재배포된다.
- webhook URL의 `<uuid>`는 인증 없는 트리거 엔드포인트 — 외부 노출 금지.
- 주의: Portainer `POST /api/stacks/{id}/git`은 body의 `env`를 **통째로 교체**한다.
  API로 git 설정 변경 시 기존 `Env`를 GET해 그대로 포함할 것.

## 수동 재배포

- Portainer UI → Stacks → wp-motion → Pull and redeploy
- 또는 스택 webhook URL에 `POST` (204 응답 = 수락)

## 검증

```bash
docker inspect wp-motion-app-1 --format '{{.State.StartedAt}}'   # 컨테이너 재생성 확인
docker logs wp-motion-app-1 | grep wp-init                       # "wp-init: ready at ..."
docker logs portainer --since 10m | grep wp-motion               # pull/build/deploy 로그
curl -I https://wp-demo.devfor.link/                             # 200
BASE=https://wp-demo.devfor.link node scripts/check-site.mjs     # 11개 페이지 스모크 체크
```
