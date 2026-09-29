import { createServer } from 'node:http';
import { readFile } from 'node:fs/promises';
import { fileURLToPath } from 'node:url';
import { dirname, join } from 'node:path';

const root=join(dirname(fileURLToPath(import.meta.url)),'..');
const allowed=new Set([
  'index.html','about/index.html','contact/index.html',
  'works/index.html','works/aster/index.html','works/namu/index.html','works/forma/index.html',
  'insights/index.html','insights/motion-matters/index.html','insights/quiet-design/index.html','insights/better-stories/index.html',
  'assets/site.css','assets/site.js','assets/aster.svg','assets/namu.svg','assets/forma.svg',
  'assets/hero-dream.jpg','assets/logo-mark.svg','assets/morrow-logo.svg','assets/morrow-logo-light.svg','assets/favicon.svg'
]);
const mime={html:'text/html; charset=utf-8',css:'text/css; charset=utf-8',js:'text/javascript; charset=utf-8',svg:'image/svg+xml',jpg:'image/jpeg'};
const server=createServer(async(req,res)=>{
  if(req.method!=='GET'&&req.method!=='HEAD'){res.writeHead(405);res.end();return}
  let path;
  try{path=decodeURIComponent(new URL(req.url,'http://localhost').pathname)}catch{res.writeHead(400);res.end();return}
  const relative=path.replace(/^\//,'')+(path.endsWith('/')?'index.html':'');
  if(!allowed.has(relative)){res.writeHead(404);res.end('Not found');return}
  try{const body=await readFile(join(root,relative));const ext=relative.split('.').pop();res.writeHead(200,{'content-type':mime[ext]||'application/octet-stream','cache-control':'no-store'});res.end(req.method==='HEAD'?undefined:body)}catch{res.writeHead(404);res.end('Not found')}
});
server.listen(4173,'127.0.0.1',()=>console.log('Demo ready at http://127.0.0.1:4173'));
