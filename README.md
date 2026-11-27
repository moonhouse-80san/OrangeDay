# OrangeDay 테마 — 문하우스 수정 V2.0

야비아저씨(OrangeDay)가 공개한 레이아웃·게시판 스킨에 문하우스가 기능을 더한 수정판입니다.

| 항목 | 내용 |
| --- | --- |
| 종류 | 레이아웃 2종 + 게시판 스킨 1종 |
| 버전 | 2.0 (레이아웃 2.0 / 게시판 스킨 2.0) |
| 원작자 | 야비아저씨 (OrangeDay, https://www.orangeday.com) |
| 원본 출처 | https://xetown.com/download/1817419 · https://github.com/OrangeDayCom/rhymix-layout |
| 수정 | 80san (문하우스) |
| 적용 예 | https://moonhouse.co.kr/qa (수정판) · https://moonhouse.co.kr/guest (원본 테마) |
| 최종 확인 환경 | Rhymix 2.1.20 |

## 이 저장소에 들어 있는 것

| 구성 | 설치 경로 |
| --- | --- |
| 블로그형 레이아웃 `Oday_blog` | `/layouts/Oday_blog` |
| 호라이즌 레이아웃 `Oday_horizon` | `/layouts/Oday_horizon` |
| 게시판 스킨 `OrangeDay_board` 2.0 | `/modules/board/skins/OrangeDay_board` |
| 공통 css·js `_assets` | `/ _assets` (사이트 루트) |

> 원본 테마 게시물에는 멤버·쪽지·검색 스킨과 위젯 스킨도 들어 있지만, **이 저장소에는 레이아웃 2종·게시판 스킨·`_assets`만** 있습니다.

## 설치

1. 저장소의 폴더를 사이트 루트에 그대로 올립니다.
   - `layouts/Oday_blog`, `layouts/Oday_horizon`
   - `modules/board/skins/OrangeDay_board`
   - `_assets` (사이트 루트에 생성)
2. 관리자 > 사이트 디자인 > 레이아웃에서 **OrangeDay 블로그** 또는 **OrangeDay 호라이즌**을 선택합니다.
3. 게시판 스킨을 **OrangeDay 게시판 스킨 2.0**으로 선택합니다.
4. 관리자 > 캐시파일 재생성.

`_assets` 폴더는 레이아웃·게시판이 함께 쓰는 css·js를 모아 둔 곳입니다. 다른 위치로 옮기면 경로를 일일이 고쳐야 하니 **루트의 `_assets` 그대로** 두는 편이 편합니다.

## 문하우스 수정판 특징

### 게시판 스킨

- 프로필을 등록하지 않은 회원도 이미지로 출력
- 게시판 유형에 **"처음만 썸네일형"** 추가
  - 확장변수로 날짜 시작 기능
  - 목록 내용글 아래에 댓글 출력 여부 선택
- 공지사항을 폴딩으로 출력
- 게시판 설정 위저드 사용
- 첨부파일 확장자 필터 기능
- 댓글 + 추천 버튼 출력
- 광고 삽입 기능 (적용 예: https://moonhouse.co.kr/qa)
- 졸졸이 스토커 출력
- 게시물 주소 복사 버튼
- 방명록형 세부 기능 — 댓글창 폴딩, 좋아요, 스크랩
  (적용 예: https://moonhouse.co.kr/guest)
- 게시판 상단 카테고리 출력 선택과 접기 기능 (적용 예: https://moonhouse.co.kr/total1)

### 레이아웃

- 폰트 선택 기능 — **나눔스퀘어 네오**를 기본으로
- 메인 정렬이 "꽉 찬 화면"일 때 본문 사이즈 지정
- 레이아웃 설정 버튼 추가
- 라이믹스 버전 출력
- 다른 게시판 스킨을 쓸 때도 다크모드(배경색 등) 지원

### 공통

- 다크모드 / 대표 색상 지정 / 레이아웃 지정 등을 **쿠키**로 기억
- 게시판 유형: 목록형-ul, 목록형-table, 갤러리형, 웹진형, 웹진리스트형, 북마크형, 방명록, 입력폼, 블로그, 히스토리, 유튜브
- 게시판 오른쪽 위 톱니바퀴를 누르면 게시판 유형을 바꿀 수 있습니다.

![레이아웃 본문 가로폭 설정](https://github.com/moonhouse-80san/OrangeDay/assets/164500431/cb222cce-4342-4fdd-8296-c106269522b2)

![방명록 스킨 수정](https://github.com/moonhouse-80san/OrangeDay/assets/164500431/95e7d6fc-e98b-49f4-9035-daa52e55a4af)

![첫 글만 썸네일 스킨](https://github.com/moonhouse-80san/OrangeDay/assets/164500431/74f6a869-8446-4c41-b394-fdb05e141e4c)

## 주의 사항

- **`_assets` 폴더가 없으면 레이아웃과 게시판이 깨집니다.** 사이트 루트에 함께 올렸는지 확인하세요.
- 레이아웃과 게시판이 서로 맞물린 설정이 많습니다. 게시판 스킨만 따로 써도 문제는 없지만, 두 레이아웃 중 하나를 함께 쓰는 것이 원래 설계입니다.
- 원작자가 "개인 사용 목적으로 만든 스킨이라 오류가 있을 수 있고, 정리되지 않은 코드와 파일이 있다"고 밝힌 자료입니다. 문하우스 수정판도 그 위에 기능을 더한 것이므로 예상치 못한 동작이 있을 수 있습니다.
- 입력폼형 게시판은 윤삼님의 **폼위젯**(`ap_form`)이 필요합니다. 폼형 게시판을 쓰지 않으면 설치하지 않아도 됩니다.
- 카카오톡 인앱 브라우저 등 일부 환경에서 다크모드 쿠키가 유지되지 않을 수 있습니다.
- 원작자(야비아저씨)와 원본 출처 표기를 지우지 마세요. 원본 테마의 라이선스 조건을 따릅니다.
- 원본 테마 전체(멤버·쪽지·검색 스킨 포함)는 https://xetown.com/download/1817419 에서 받으세요.

## 참고 링크

- 원본 배포: https://xetown.com/download/1817419
- 원본 GitHub: https://github.com/OrangeDayCom/rhymix-layout
- 원본 미리보기: https://www.orangeday.kr/ · 간단 매뉴얼: https://www.orangeday.kr/SkinForum/
- 수정판 자료실: https://moonhouse.co.kr/xedata/590652 (원본) · https://moonhouse.co.kr/xetip/590665 (수정판)
