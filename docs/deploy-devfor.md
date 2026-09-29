# devfor.link 배포 (wp-demo.devfor.link)

Portainer Git 스택으로 배포하는 설정. 정적 사이트를 nginx 이미지로 빌드해 서빙한다.

## 구성

- `Dockerfile` — `nginx:1.27-alpine` + 저장소 정적 파일을 `/usr/share/nginx/html`에 복사.
  사이트 대상 파일은 `scripts/dev-server.mjs`의 allowlist와 동일하며,
  `.dockerignore`가 docs/scripts/설정 파일을 이미지에서 제외한다.
- `docker-compose.yml` — `app` 서비스 1개 (빌드 이미지, :80)
- Traefik 라우터 `wp-demo` → `Host(wp-demo.devfor.link)`, web+websecure,
  Let's Encrypt (`letsencrypt` resolver)
- 미들웨어: `crowdsec-bouncer@file`, `global-ratelimit@file`,
  `sablier-wp-demo@file` (공유 `/home/choi/project/conf/traefik/dynamic.yml`에 등록됨)
- Sablier 그룹 `wp-demo` — idle 시 stop, 요청 시 wakeup
- 외부 네트워크: `traefik_default` (`${TRAEFIK_NETWORK}`로 오버라이드 가능)
- DB 사용 없음 — 스택 Env의 `DB_*`/`DATABASE_URL`은 추후 확장용으로 남겨둠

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
docker logs portainer --since 10m | grep wp-motion               # pull/build/deploy 로그
curl -I https://wp-demo.devfor.link/                             # 200
```
