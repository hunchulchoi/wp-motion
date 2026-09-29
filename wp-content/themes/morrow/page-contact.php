<?php
/**
 * Contact — demo form (client-side validation only, nothing is sent).
 */
get_header();
?>
<main id="main">
	<section class="shell page-hero compact">
		<span class="eyebrow">Start a conversation</span>
		<h1 class="page-title reveal">Tell us<br><em>what's next.</em></h1>
		<div class="page-hero-bottom">
			<span>LET'S TALK</span>
			<p>새로운 생각이 있다면 들려주세요. 이 폼은 기능 시연용이며 실제로 메시지를 전송하지 않습니다.</p>
		</div>
	</section>
	<section class="section shell contact-layout">
		<div>
			<span class="eyebrow">Get in touch</span>
			<h2 class="contact-aside">좋은 시작은<br>대화에서.</h2>
			<p>브랜드, 디지털 경험, 그리고 그 사이의 모든 이야기.</p>
			<a class="text-link" href="mailto:hello@example.com"><span>hello@example.com</span><span>↗</span></a>
			<p class="demo-mark">이 연락처 역시 가상 데모용입니다.</p>
		</div>
		<form class="contact-form" novalidate>
			<div class="form-grid">
				<label>이름 <span>*</span><input name="name" autocomplete="name" required placeholder="이름을 입력해 주세요"></label>
				<label>이메일 <span>*</span><input name="email" type="email" autocomplete="email" required placeholder="name@company.com"></label>
			</div>
			<label>프로젝트 유형<select name="type"><option value="">선택해 주세요</option><option>브랜드 경험</option><option>디지털 제품</option><option>공간과 콘텐츠</option></select></label>
			<label>어떤 이야기를 나누고 싶나요? <span>*</span><textarea name="message" rows="5" required placeholder="프로젝트의 배경과 목표를 알려주세요"></textarea></label>
			<p class="form-message" role="status" aria-live="polite"></p>
			<button class="submit-button" type="submit">문의 시연하기 <span aria-hidden="true">↗</span></button>
			<p class="demo-mark">데모 화면입니다. 입력한 내용은 저장하거나 전송하지 않습니다.</p>
		</form>
	</section>
</main>
<?php get_footer(); ?>
