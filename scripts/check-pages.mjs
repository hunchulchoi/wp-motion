import { readFileSync, existsSync } from 'node:fs';
import { join } from 'node:path';
import { fileURLToPath } from 'node:url';
import { runInNewContext } from 'node:vm';

const root=join(fileURLToPath(new URL('..',import.meta.url)));
const source=readFileSync(join(root,'assets/site.js'),'utf8');
const pages=['','about/','works/','works/aster/','works/namu/','works/forma/','insights/','insights/motion-matters/','insights/quiet-design/','insights/better-stories/','contact/'];
let checkedLinks=0;
for(const route of pages){
  const file=join(root,route,'index.html');
  const html=readFileSync(file,'utf8');
  const page=html.match(/data-page="([^"]+)"/)?.[1];
  const base=html.match(/data-base="([^"]*)"/)?.[1];
  const slug=html.match(/data-slug="([^"]+)"/)?.[1]||'';
  const ogImage=html.match(/<meta property="og:image" content="([^"]+)"/ )?.[1];
  const favicon=html.match(/<link rel="icon" type="image\/svg\+xml" href="([^"]+)"/ )?.[1];
  if(!page||base===undefined||!/<title>[^<]+<\/title>/.test(html)||!/<meta name="description"/.test(html)||!ogImage||!favicon)throw Error(`Missing page metadata: ${route||'home'}`);
  const imagePath=new URL(ogImage,`https://demo.local/${route}`).pathname.slice(1);
  if(!existsSync(join(root,imagePath)))throw Error(`Missing social image example: ${route||'home'}`);
  const faviconPath=new URL(favicon,`https://demo.local/${route}`).pathname.slice(1);
  if(!existsSync(join(root,faviconPath)))throw Error(`Missing favicon: ${route||'home'}`);
  const app={innerHTML:'',querySelectorAll:()=>[]};
  const document={body:{dataset:{page,base,slug}},getElementById:()=>app,querySelector:()=>null,querySelectorAll:()=>[],addEventListener:()=>{},createTreeWalker:()=>({nextNode:()=>false})};
  runInNewContext(source,{document,window:{},NodeFilter:{SHOW_TEXT:4},console});
  if(!app.innerHTML.includes('<main id="main">')||!app.innerHTML.includes('<h1'))throw Error(`Page did not render: ${route||'home'}`);
  for(const [,value] of app.innerHTML.matchAll(/(?:href|src)="([^"]+)"/g)){
    if(value.startsWith('#')||value.startsWith('mailto:'))continue;
    const url=new URL(value,`https://demo.local/${route}`);
    if(url.origin!=='https://demo.local')continue;
    const relative=decodeURIComponent(url.pathname).replace(/^\//,'');
    const target=join(root,relative,url.pathname.endsWith('/')?'index.html':'');
    if(!existsSync(target))throw Error(`Broken link from ${route||'home'}: ${value}`);
    checkedLinks++;
  }
}
console.log(`Checked ${pages.length} pages and ${checkedLinks} local links/assets.`);
