/* Front-end interactions for the Morrow theme (ported from the static demo). */
const menu=document.querySelector('.menu-button');
menu?.addEventListener('click',()=>{const open=menu.getAttribute('aria-expanded')!=='true';menu.setAttribute('aria-expanded',String(open));menu.setAttribute('aria-label',open?'메뉴 닫기':'메뉴 열기');document.getElementById('site-nav').classList.toggle('open',open)});
document.addEventListener('keydown',event=>{if(event.key==='Escape'&&menu?.getAttribute('aria-expanded')==='true'){menu.setAttribute('aria-expanded','false');menu.setAttribute('aria-label','메뉴 열기');document.getElementById('site-nav').classList.remove('open');menu.focus()}});
function applyInsightFilters(archive){
  const list=archive?.querySelector('.article-list');
  if(!list)return;
  const category=archive.querySelector('[data-filter-group="category"] .filter-button.active')?.dataset.category||'all';
  const tag=archive.querySelector('[data-filter-group="tag"] .filter-button.active')?.dataset.tag||'all';
  const rows=[...list.querySelectorAll('.article-row')];
  rows.forEach(row=>{const tags=(row.dataset.tags||'').split(' ');row.hidden=(category!=='all'&&row.dataset.category!==category)||(tag!=='all'&&!tags.includes(tag))});
  const empty=archive.querySelector('.empty-state');
  if(empty)empty.hidden=rows.some(row=>!row.hidden);
}
document.querySelectorAll('.filter-bar').forEach(bar=>bar.addEventListener('click',event=>{
  const button=event.target.closest('.filter-button');
  if(!button||!bar.contains(button))return;
  bar.querySelectorAll('.filter-button').forEach(item=>{const active=item===button;item.classList.toggle('active',active);item.setAttribute('aria-pressed',String(active))});
  const archive=bar.closest('.archive');
  if(button.dataset.filter===undefined&&archive?.querySelector('.article-list')){applyInsightFilters(archive);return}
  const key=button.dataset.filter!==undefined?'filter':'category';
  const value=button.dataset[key];
  const cards=bar.nextElementSibling.querySelectorAll('a');
  cards.forEach(card=>{card.hidden=value!=='all'&&card.dataset[key]!==value});
  const empty=bar.parentElement.querySelector('.empty-state');
  if(empty)empty.hidden=[...cards].some(card=>!card.hidden);
}));
document.querySelectorAll('.archive').forEach(applyInsightFilters);
const form=document.querySelector('.contact-form');
form?.addEventListener('submit',event=>{event.preventDefault();const fields=[...form.querySelectorAll('input[required],textarea[required]')];fields.forEach(field=>field.setAttribute('aria-invalid',String(!field.checkValidity())));const invalid=fields.find(field=>!field.checkValidity());const message=form.querySelector('.form-message');if(invalid){message.textContent=currentLanguage==='en'?'Check the required fields and email format.':'필수 항목을 확인해 주세요. 이메일 형식도 확인해 주세요.';message.classList.remove('success');invalid.focus();return}message.textContent=currentLanguage==='en'?'Looks good! This demo did not send your message.':'입력 확인 완료! 데모이므로 내용은 전송되지 않았습니다.';message.classList.add('success');form.reset()});
form?.addEventListener('input',event=>{const field=event.target;if(field.matches('[aria-invalid]'))field.setAttribute('aria-invalid',String(!field.checkValidity()))});
const progress=document.querySelector('.reading-progress');
if(progress){let ticking=false;const update=()=>{const max=document.documentElement.scrollHeight-innerHeight;progress.style.width=(max>0?Math.min(100,Math.max(0,scrollY/max*100)):0)+'%';ticking=false};addEventListener('scroll',()=>{if(!ticking){requestAnimationFrame(update);ticking=true}},{passive:true});update()}
const textEN={
  '본문으로 건너뛰기':'Skip to content','가상의 브랜드와 콘텐츠로 만든 제안용 데모입니다.':'A concept demo with a fictional brand and content.',
  '브랜드의 내일을 말하는 방식.':'A new language for tomorrow’s brands.','우리는 그 다음 장면을 디자인합니다.':'We design the scene that comes next.',
  '형태에 이유를 담고,':'We give form a reason,','움직임에':'and motion a','방향을 더합니다.':'sense of direction.',
  '모든 프로젝트':'All projects','프로젝트 보기':'Explore projects','모든 인사이트':'All insights',
  '질문에서 시작해 브랜드의 방향을 찾습니다.':'We begin with questions to find a brand’s direction.',
  '의미 있는 형태로 이야기를 전달합니다.':'We tell stories through meaningful form.',
  '화면 위에 살아 있는 경험을 만듭니다.':'We make digital experiences come alive.',
  '작은 아이디어가 큰 변화를 만든다고 믿습니다. 우리는 브랜드의 본질을 찾고, 다음을 향한 경험을 설계합니다.':'We believe small ideas can lead to big change. We find a brand’s essence and design experiences for what comes next.',
  '좋은 시작은':'A good start is','대화에서.':'a conversation.',
  '우리는 보기 좋은 결과보다 오래 남는 이유를 먼저 찾습니다. 서로 다른 관점을 연결하고, 전략과 디자인, 기술이 같은 방향을 보게 만듭니다.':'We look for lasting purpose before polished outcomes. We connect perspectives so strategy, design, and technology move together.',
  '깊이 듣기':'Listen deeply','브랜드의 이야기와 사용자의 맥락을 함께 듣습니다.':'We listen to brand stories and user context.',
  '명확히 만들기':'Make it clear','핵심 메시지를 선명한 시스템과 화면으로 만듭니다.':'We shape the core message into a clear system and interface.',
  '살아 움직이기':'Bring it to life','필요한 곳에 움직임을 더해 경험의 흐름을 돕습니다.':'We add motion where it helps the experience flow.',
  '브랜드와 제품, 공간을 위한 가상 프로젝트입니다. 서로 다른 과제를 하나의 선명한 경험으로 연결합니다.':'Fictional projects for brands, products, and spaces. Different challenges, one clear experience.',
  '문화를 더 가까이 느끼는 새로운 방식.':'A new way to feel closer to culture.','복잡한 데이터를 자연스러운 흐름으로.':'Making complex data feel natural.',
  '공간의 가능성을 브랜드 언어로.':'Turning the potential of space into brand language.',
  '가상의 프로젝트,':'A fictional project,','구체적인 접근.':'a considered approach.',
  '문제':'Challenge','접근':'Approach','결과':'Outcome',
  '많은 프로그램을 소개하면서도 하나의 브랜드로 기억되어야 했습니다.':'Many programs needed to feel like one memorable brand.',
  '여러 장면을 이어 주는 원형 그래픽과 따뜻한 색을 경험의 중심에 두었습니다.':'Circular graphics and warm color connect the different moments.',
  '탐색부터 예약으로 이어지는 흐름을 하나의 리듬으로 정리한 가상 디자인 사례입니다.':'A fictional design study that gives discovery and booking a shared rhythm.',
  '서로 다른 운영 지표를 한눈에 이해하기 어려웠습니다.':'Different operational metrics were hard to understand at a glance.',
  '반복되는 원형 구조와 명료한 정보 위계로 중요한 결정을 돕는 화면을 설계했습니다.':'Repeating circles and clear hierarchy help people make decisions.',
  '데이터를 읽는 부담을 덜어 주는 가상 제품 경험을 제안했습니다.':'A fictional product experience that makes data easier to read.',
  '공간마다 다른 개성이 하나의 브랜드 안에서 드러나야 했습니다.':'Each space needed its own character within one brand.',
  '건축적 선과 넓은 여백으로 공간의 표정을 디지털 화면에 옮겼습니다.':'Architectural lines and generous space carry its character onto the screen.',
  '방문 전부터 장소의 분위기를 느낄 수 있는 가상 브랜드 경험을 구성했습니다.':'A fictional brand experience that conveys the place before a visit.',
  '우리가 일하며 마주한 질문과 생각을 기록합니다. 모두 데모를 위한 가상 글입니다.':'Notes on the questions we encounter in our practice. All articles are fictional demo content.',
  '움직임은 어떻게 방향을 만드는가':'How motion gives direction','조용한 디자인이 오래 남는 이유':'Why quiet design stays with us','브랜드의 다음 이야기를 찾는 질문':'Questions that find a brand’s next story',
  '좋은 모션은 시선을 붙잡는 동시에 다음 행동을 알려줍니다.':'Good motion catches the eye and guides the next action.',
  '요소를 덜어 낼수록 메시지는 더 선명해집니다.':'The message becomes clearer as we remove what is unnecessary.',
  '보여 주기 전에 무엇을 말할지부터 정합니다.':'We decide what to say before deciding what to show.',
  '좋은 경험은 눈에 띄는 장면에서 시작될 수 있지만, 오래 기억되는 이유는 그 장면이 전하는 방향에 있습니다.':'A strong experience may begin with a striking scene, but its direction is what stays with us.',
  '무엇을 보여 줄지보다':'Before asking what to show,','왜 움직이는지':'ask why it moves',
  '모션은 장식이 아니라 이야기의 순서입니다. 사용자가 어디에 있는지, 다음에 무엇을 볼 수 있는지를 자연스럽게 알려줄 때 화면의 움직임은 의미를 갖습니다.':'Motion is the order of a story. It has meaning when it helps people see where they are and what comes next.',
  '브랜드의 이야기를 설계할 때도 같은 질문을 합니다. 이 변화가 내용을 더 잘 이해하게 하는가? 시선을 붙잡는 시간보다 이해를 돕는 순간을 먼저 살핍니다.':'We ask the same question when shaping a brand story: does this change make the content easier to understand?',
  '좋은 움직임은 화면을 바꾸는 동시에 생각의 흐름을 이어 줍니다.':'Good motion changes the screen while keeping the thought in motion.',
  '작은 장면의 리듬':'The rhythm of small moments',
  '페이지에 들어오는 첫 문장, 프로젝트를 넘겨보는 카드, 긴 글을 읽는 진행 표시. 작은 장면마다 서로 다른 역할이 있습니다. 모두가 같은 속도로 움직일 필요는 없습니다.':'The opening line, a project card, and the progress of a long read each serve a different purpose. They need not move at the same pace.',
  '그래서 우리는 필요한 곳에서만 움직이고, 사용자가 멈추고 싶을 때 함께 멈추는 경험을 지향합니다. 이 글은 가상 데모를 위한 샘플 콘텐츠입니다.':'We move only where it helps, and pause when the reader wants to pause. This is sample content for a fictional demo.',
  '조용한 디자인은 빈 화면이 아닙니다. 가장 중요한 것을 위해 나머지 요소의 역할을 신중히 정한 결과입니다.':'Quiet design is not an empty screen. It is the result of choosing what matters most.',
  '덜어낼수록':'The less we add,','선명해지는 것':'the clearer it becomes',
  '화면에 더 많은 요소를 더하면 정보가 풍부해 보일 수 있습니다. 그러나 모든 요소가 동시에 말하면 사용자는 어디에 집중해야 할지 알기 어렵습니다.':'Adding more elements can make a screen feel rich, but when everything speaks at once, focus becomes difficult.',
  '우리는 먼저 핵심 메시지를 한 문장으로 정리합니다. 그다음 이 문장을 돕지 않는 요소를 줄이고, 필요한 정보가 자연스럽게 드러나는 순서를 만듭니다.':'We start by stating the core message in one sentence, then remove what does not support it.',
  '여백은 비어 있는 곳이 아니라 메시지가 숨 쉴 수 있는 공간입니다.':'Space is where a message can breathe.',
  '오래 남는 리듬':'A lasting rhythm',
  '타이포그래피, 간격, 색의 대비가 안정적인 리듬을 만들면 특별한 효과 없이도 브랜드의 성격이 전달됩니다.':'Type, spacing, and contrast can give a brand character without extra effects.',
  '절제는 개성을 줄이는 일이 아닙니다. 중요한 부분의 개성을 더 또렷하게 만드는 선택입니다. 이 글은 가상 데모용 샘플입니다.':'Restraint does not erase character. It makes what matters more distinct. This is fictional demo content.',
  '브랜드의 다음 이야기를 찾으려면 새로운 표현을 고르기 전에 지금 사람들에게 무엇을 남기고 싶은지 물어야 합니다.':'To find a brand’s next story, ask what it should leave with people before choosing a new expression.',
  '첫 질문은':'The first question','언제나 사람에게':'is always about people',
  '브랜드는 혼자 말하지 않습니다. 사람들이 겪는 문제와 기대를 이해할 때 비로소 이야기의 출발점이 생깁니다.':'A brand does not speak alone. Its story begins by understanding people’s needs and hopes.',
  '우리는 고객의 목소리와 내부의 생각을 함께 듣고 반복해서 나타나는 단어를 찾습니다. 그 안에 브랜드가 앞으로 지켜야 할 태도가 있습니다.':'We listen to customers and teams, then look for recurring words that reveal the brand’s enduring promise.',
  '좋은 이야기는 큰 목소리보다 정확한 관찰에서 시작됩니다.':'A good story starts with close observation, not a louder voice.',
  '다음 장면을 향해':'Toward the next scene',
  '핵심을 찾은 뒤에는 이를 화면과 문구, 움직임으로 옮깁니다. 각 접점이 같은 약속을 전할 때 경험은 일관성을 얻습니다.':'Once we find the core idea, we carry it into screens, words, and motion.',
  '한 번의 캠페인보다 오래 사용할 수 있는 언어와 시스템을 만드는 것이 목표입니다. 이 글은 가상 데모용 샘플입니다.':'The goal is a lasting language and system, beyond one campaign. This is fictional demo content.',
  '새로운 생각이 있다면 들려주세요. 이 폼은 기능 시연용이며 실제로 메시지를 전송하지 않습니다.':'Tell us what you are thinking. This form is a demo and does not send messages.',
  '브랜드, 디지털 경험, 그리고 그 사이의 모든 이야기.':'Brands, digital experiences, and everything in between.',
  '이 연락처 역시 가상 데모용입니다.':'This address is also fictional.','이름':'Name','이메일':'Email','프로젝트 유형':'Project type',
  '선택해 주세요':'Please select','브랜드 경험':'Brand experience','디지털 제품':'Digital product','공간과 콘텐츠':'Space and content',
  '어떤 이야기를 나누고 싶나요?':'What would you like to discuss?','문의 시연하기':'Try the demo form',
  '데모 화면입니다. 입력한 내용은 저장하거나 전송하지 않습니다.':'Demo only. Your input is neither saved nor sent.',
  '해당 분류의 프로젝트가 없습니다.':'No projects in this category.','필수 항목을 확인해 주세요. 이메일 형식도 확인해 주세요.':'Check the required fields and email format.',
  '입력 확인 완료! 데모이므로 내용은 전송되지 않았습니다.':'Looks good! This demo did not send your message.'
};
const placeholdersEN={'이름을 입력해 주세요':'Enter your name','name@company.com':'name@company.com','프로젝트의 배경과 목표를 알려주세요':'Tell us about your project and goals'};
const translatable=[];
const walker=document.createTreeWalker(document.body,NodeFilter.SHOW_TEXT,{acceptNode:n=>/^(SCRIPT|STYLE)$/.test(n.parentElement.tagName)?NodeFilter.FILTER_REJECT:NodeFilter.FILTER_ACCEPT});
while(walker.nextNode()){const node=walker.currentNode;const original=node.nodeValue;const key=original.trim();if(textEN[key])translatable.push({node,original,key})}
const placeholderFields=[...document.querySelectorAll('[placeholder]')].map(node=>({node,original:node.placeholder}));
let currentLanguage=document.documentElement.lang.toLowerCase().startsWith('en')?'en':'ko';
function setLanguage(language){currentLanguage=language;document.documentElement.lang=language;translatable.forEach(({node,original,key})=>{node.nodeValue=language==='en'?original.replace(key,textEN[key]):original});placeholderFields.forEach(({node,original})=>{node.placeholder=language==='en'?(placeholdersEN[original]||original):original});const button=document.querySelector('.lang-button');button.innerHTML=language==='en'?'EN <span aria-hidden="true">/</span> KR':'KR <span aria-hidden="true">/</span> EN';button.setAttribute('aria-label',language==='en'?'Switch language, current English':'언어 전환, 현재 한국어');window.dispatchEvent(new Event('languagechange'));try{sessionStorage.setItem('morrow-language',language)}catch{}}
document.querySelector('.lang-button')?.addEventListener('click',()=>setLanguage(currentLanguage==='ko'?'en':'ko'));
try{if(sessionStorage.getItem('morrow-language')==='en')setLanguage('en')}catch{}
if(document.documentElement.lang&&document.documentElement.lang.startsWith('en'))setLanguage('en')
if('IntersectionObserver' in window){const observer=new IntersectionObserver(entries=>{entries.forEach(entry=>{if(entry.isIntersecting){entry.target.classList.add('is-visible');observer.unobserve(entry.target)}})},{threshold:.12});document.querySelectorAll('.reveal').forEach(el=>observer.observe(el))}else document.querySelectorAll('.reveal').forEach(el=>el.classList.add('is-visible'));


// Motion study: cycle through shape, rhythm, and flow while the section is visible.
const motionStudy=document.querySelector('.motion-study');
const motionModes=['shape','rhythm','flow'];
let motionTimer=0,motionVisible=false,motionPaused=false;
const motionPreference=matchMedia('(prefers-reduced-motion: reduce)');
const motionToggle=document.querySelector('.motion-toggle');
function setMotionMode(mode){
  if(!motionStudy||!motionModes.includes(mode))return;
  motionStudy.dataset.mode=mode;
  motionStudy.querySelectorAll('[data-motion-mode]').forEach(button=>button.setAttribute('aria-pressed',String(button.dataset.motionMode===mode)));
  motionStudy.querySelectorAll('[data-motion-caption]').forEach(caption=>caption.hidden=caption.dataset.motionCaption!==mode);
}
function updateMotion(){
  clearTimeout(motionTimer);motionTimer=0;
  const reduced=motionPreference.matches;
  document.body.classList.toggle('motion-paused',motionPaused);
  if(motionToggle){
    const paused=motionPaused||reduced;
    motionToggle.setAttribute('aria-pressed',String(paused));
    motionToggle.disabled=reduced;
    motionToggle.querySelector('.pause-symbol').textContent=paused?'▷':'Ⅱ';
    motionToggle.querySelector('.motion-toggle-label').textContent=reduced?(currentLanguage==='en'?'Reduced motion':'모션 최소화'):paused?(currentLanguage==='en'?'Play motion':'모션 재생하기'):(currentLanguage==='en'?'Pause motion':'모션 멈추기');
  }
  if(!motionStudy)return;
  const status=motionStudy.querySelector('[data-motion-status]');
  const blocked=motionPaused||reduced||document.hidden||!motionVisible||motionStudy.matches(':hover,:focus-within');
  if(status)status.textContent=reduced?'모션 최소화':blocked?'PAUSED':'AUTO · 05 SEC';
  if(!blocked)motionTimer=setTimeout(()=>{const i=motionModes.indexOf(motionStudy.dataset.mode);setMotionMode(motionModes[(i+1)%motionModes.length]);updateMotion()},5000);
}
motionStudy?.querySelectorAll('[data-motion-mode]').forEach(button=>button.addEventListener('click',()=>{setMotionMode(button.dataset.motionMode);updateMotion()}));
motionStudy?.addEventListener('mouseenter',updateMotion);
motionStudy?.addEventListener('mouseleave',updateMotion);
motionStudy?.addEventListener('focusin',updateMotion);
motionStudy?.addEventListener('focusout',()=>setTimeout(updateMotion,0));
motionToggle?.addEventListener('click',()=>{motionPaused=!motionPaused;updateMotion()});
motionPreference.addEventListener('change',updateMotion);
window.addEventListener('languagechange',updateMotion);
document.addEventListener('visibilitychange',updateMotion);
if(motionStudy&&'IntersectionObserver' in window){
  const motionObserver=new IntersectionObserver(entries=>{motionVisible=entries[0].isIntersecting;updateMotion()},{rootMargin:'60px'});
  motionObserver.observe(motionStudy);
}else motionVisible=Boolean(motionStudy);
updateMotion();
