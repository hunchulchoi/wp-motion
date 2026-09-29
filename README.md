# Morrow Studio 데모 MVP

위시켓 158742 공고를 바탕으로 만든 **가상 크리에이티브 스튜디오** 웹사이트 데모입니다. 회사, 프로젝트, 글, 연락처는 모두 합성 샘플입니다.

정적 HTML 데모를 **워드프레스**로 옮긴 상태입니다. `wordpress:php8.3-apache` 이미지에 `morrow` 테마와 wp-cli 자동 설치/시드를 얹어 배포합니다.

## 구조

- `wp-content/themes/morrow/` — 테마. Works는 `work` CPT(메타 박스로 문제/접근/결과 편집), Insights는 `insight` CPT + `insight_cat` 분류, About/Contact는 페이지 템플릿.
- `wp-content/themes/morrow/assets/` — 정적 데모와 동일한 `site.css`와 상호작용용 `theme.js`(KR/EN 전환, Works·Insights 카테고리/태그 필터, 리빌, 문의 폼 검증, 읽기 진행 표시).
- 홈에는 천 움직임과 물안개, 3D 선 그래픽의 자동 형태·리듬·흐름 전환을 더했습니다. 오렌지 테마와 Pretendard 글꼴을 사용하며, 모션은 일시정지하거나 시스템 설정에서 줄일 수 있습니다.
- `docker/wp-init.sh` — 엔트리포인트. Apache를 띄우고 DB 준비 후 `wp core install` → 테마 활성화 → 시드 → 퍼머링크까지 자동 수행.
- `docker/morrow-seed.php` — 데모 콘텐츠 시드(멱등, 슬러그 기준 upsert). 페이지·Works 3건·인사이트 3건과 앞 페이지 옵션을 만든다.
- `docker/morrow-languages.php` — Polylang(ko 기본 + en, `/en/` 접두어) 설정과 EN 번역 콘텐츠 시드. 플러그인은 이미지 빌드 시 포함된다.
- `docker-compose.yml` — 운영 스택(Traefik + Sablier, 외부 MariaDB).
- `compose.local.yml` — 로컬 확인용 오버라이드(전용 MariaDB + :8090 노출).

## 로컬 실행

```bash
docker network create traefik_default mariadb_default  # 최초 1회
npm run dev        # == docker compose -f docker-compose.yml -f compose.local.yml up --build
```

`http://localhost:8090` 사이트, `http://localhost:8090/wp-admin` 관리자(로컬 기본 admin / local-dev).

## 확인

```bash
npm run check      # BASE env로 대상 지정 가능 (기본 http://localhost:8090)
```

18개 URL(ko 11 + en 7)과 테마 에셋, wp-login을 점검합니다.

시연 여정: Home → Works → 분류 필터 → 프로젝트 상세 → Contact, Home → Insights → 글 상세. KR/EN 버튼은 Polylang 번역 링크로 동작한다. EN 페이지의 크롬 문자열은 기존 클라이언트 사전으로 치환되며, 문의 폼은 입력 검증만 합니다.

배포·CD는 [devfor.link 배포 문서](docs/deploy-devfor.md), 범위는 [데모 MVP 계획](docs/demo-mvp-plan.md) 참고. SEO·번역 관리 플러그인 확장, 외부 블로그 이관, 메일 전송은 아직 구현하지 않았습니다.
