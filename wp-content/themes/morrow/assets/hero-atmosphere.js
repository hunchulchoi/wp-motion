// A single GPU pass bends only the fabric and drifts soft mist above the water.
// The original photograph stays underneath as the no-WebGL/context-loss fallback.
async function initHeroAtmosphere(hero){
  const media=hero.querySelector('.hero-media');
  const photo=media?.querySelector('img');
  if(!photo)return;
  try{await photo.decode()}catch{return}
  const canvas=document.createElement('canvas');
  canvas.className='hero-atmosphere';
  canvas.setAttribute('aria-hidden','true');
  const gl=canvas.getContext('webgl',{alpha:false,antialias:false,depth:false,powerPreference:'low-power'});
  if(!gl)return;
  const shaders=[];
  function compile(type,source){
    const shader=gl.createShader(type);
    shaders.push(shader);
    gl.shaderSource(shader,source);
    gl.compileShader(shader);
    if(!gl.getShaderParameter(shader,gl.COMPILE_STATUS))throw new Error('Atmosphere shader unavailable');
    return shader;
  }
  let program,buffer,texture;
  try{
    program=gl.createProgram();
    gl.attachShader(program,compile(gl.VERTEX_SHADER,`
      attribute vec2 position;
      varying vec2 uv;
      void main(){uv=vec2(position.x*.5+.5,.5-position.y*.5);gl_Position=vec4(position,0.,1.);}
    `));
    gl.attachShader(program,compile(gl.FRAGMENT_SHADER,`
      #ifdef GL_FRAGMENT_PRECISION_HIGH
      precision highp float;
      #else
      precision mediump float;
      #endif
      uniform sampler2D photo;
      uniform vec2 crop;
      uniform vec2 alignment;
      uniform float time;
      varying vec2 uv;
      float patch(vec2 p,vec2 center,vec2 radius){
        return 1.-smoothstep(.45,1.,length((p-center)/radius));
      }
      float hash(vec2 p){return fract(sin(dot(p,vec2(127.1,311.7)))*437.5453);}
      float noise(vec2 p){
        vec2 i=floor(p),f=fract(p);f=f*f*(3.-2.*f);
        return mix(mix(hash(i),hash(i+vec2(1.,0.)),f.x),mix(hash(i+vec2(0.,1.)),hash(i+1.),f.x),f.y);
      }
      void main(){
        vec2 p=uv*crop+(1.-crop)*alignment;
        // Coordinates follow the fabric in the source photograph, even after mobile cropping.
        float fabric=max(patch(p,vec2(.405,.09),vec2(.16,.24)),patch(p,vec2(.47,.255),vec2(.11,.13)));
        fabric=max(fabric,patch(p,vec2(.59,.365),vec2(.17,.12)));
        fabric=max(fabric,patch(p,vec2(.73,.47),vec2(.15,.16)));
        fabric=max(fabric,patch(p,vec2(.815,.62),vec2(.10,.135)));
        fabric*=smoothstep(0.,.13,p.y)*(1.-smoothstep(.69,.77,p.y));
        float wave=sin(p.x*21.-p.y*12.-time*.85);
        float ripple=sin(p.x*43.+p.y*19.-time*1.35);
        vec2 bend=vec2(wave*.0022,(wave*.0038+ripple*.0012))*fabric;
        vec3 color=texture2D(photo,clamp(p+bend,vec2(.001),vec2(.999))).rgb;
        color*=1.+fabric*.018*sin(p.x*25.-p.y*16.-time*.85);
        // Two broad, slowly advected noise fields form wisps, not a flat white overlay.
        float cloud=noise(vec2(p.x*4.5-time*.025,p.y*14.+time*.009));
        cloud=cloud*.7+noise(vec2(p.x*10.+time*.035,p.y*23.-time*.018))*.3;
        float waterline=.754+.017*sin(p.x*8.+time*.12);
        float band=exp(-pow((p.y-waterline)/.061,2.));
        float mist=band*smoothstep(.27,.78,cloud)*.17;
        mist*=smoothstep(.05,.35,p.x)*(1.-smoothstep(.94,1.,p.x));
        color=mix(color,vec3(.70,.67,.59),mist);
        gl_FragColor=vec4(color,1.);
      }
    `));
    gl.linkProgram(program);
    if(!gl.getProgramParameter(program,gl.LINK_STATUS))throw new Error('Atmosphere program unavailable');
    gl.useProgram(program);
    buffer=gl.createBuffer();
    gl.bindBuffer(gl.ARRAY_BUFFER,buffer);
    gl.bufferData(gl.ARRAY_BUFFER,new Float32Array([-1,-1,1,-1,-1,1,-1,1,1,-1,1,1]),gl.STATIC_DRAW);
    const position=gl.getAttribLocation(program,'position');
    gl.enableVertexAttribArray(position);
    gl.vertexAttribPointer(position,2,gl.FLOAT,false,0,0);
    texture=gl.createTexture();
    gl.bindTexture(gl.TEXTURE_2D,texture);
    gl.texParameteri(gl.TEXTURE_2D,gl.TEXTURE_MIN_FILTER,gl.LINEAR);
    gl.texParameteri(gl.TEXTURE_2D,gl.TEXTURE_MAG_FILTER,gl.LINEAR);
    gl.texParameteri(gl.TEXTURE_2D,gl.TEXTURE_WRAP_S,gl.CLAMP_TO_EDGE);
    gl.texParameteri(gl.TEXTURE_2D,gl.TEXTURE_WRAP_T,gl.CLAMP_TO_EDGE);
    gl.texImage2D(gl.TEXTURE_2D,0,gl.RGB,gl.RGB,gl.UNSIGNED_BYTE,photo);
  }catch{
    shaders.forEach(shader=>gl.deleteShader(shader));
    if(program)gl.deleteProgram(program);
    if(buffer)gl.deleteBuffer(buffer);
    if(texture)gl.deleteTexture(texture);
    return;
  }
  shaders.forEach(shader=>{gl.detachShader(program,shader);gl.deleteShader(shader)});
  const timeLocation=gl.getUniformLocation(program,'time');
  const cropLocation=gl.getUniformLocation(program,'crop');
  const alignmentLocation=gl.getUniformLocation(program,'alignment');
  const preference=window.matchMedia('(prefers-reduced-motion: reduce)');
  let frame=0,last=0,elapsed=0,visible=true,lost=false;
  function draw(){
    gl.uniform1f(timeLocation,elapsed);
    gl.drawArrays(gl.TRIANGLES,0,6);
  }
  function resize(){
    const width=media.clientWidth,height=media.clientHeight;
    if(!width||!height||lost)return;
    // Bound GPU work on retina and large displays; no full-resolution CPU filters.
    const density=Math.min(window.devicePixelRatio||1,1.5,1600/width,1100/height);
    canvas.width=Math.round(width*density);canvas.height=Math.round(height*density);
    gl.viewport(0,0,canvas.width,canvas.height);
    const scale=Math.max(width/photo.naturalWidth,height/photo.naturalHeight);
    gl.uniform2f(cropLocation,width/(photo.naturalWidth*scale),height/(photo.naturalHeight*scale));
    gl.uniform2f(alignmentLocation,innerWidth<=800?.58:.5,innerWidth<=800?.5:.48);
    draw();
  }
  function tick(now){
    frame=requestAnimationFrame(tick);
    if(!last){last=now;return}
    if(now-last<1000/30)return;
    elapsed+=Math.min((now-last)/1000,.1);last=now;
    draw();
  }
  function sync(){
    cancelAnimationFrame(frame);frame=0;last=0;
    media.classList.toggle('has-atmosphere',!preference.matches&&!lost);
    if(!lost&&!preference.matches&&!document.hidden&&visible&&!document.body.classList.contains('motion-paused'))frame=requestAnimationFrame(tick);
  }
  media.append(canvas);
  const resizer=new ResizeObserver(resize);
  resizer.observe(media);
  const motionObserver=new MutationObserver(sync);
  motionObserver.observe(document.body,{attributes:true,attributeFilter:['class']});
  const visibilityObserver=new IntersectionObserver(entries=>{visible=entries[0].isIntersecting;sync()});
  visibilityObserver.observe(hero);
  preference.addEventListener('change',sync);
  document.addEventListener('visibilitychange',sync);
  canvas.addEventListener('webglcontextlost',()=>{
    lost=true;sync();
    resizer.disconnect();motionObserver.disconnect();visibilityObserver.disconnect();
    preference.removeEventListener('change',sync);
    document.removeEventListener('visibilitychange',sync);
  });
  resize();sync();
}

const homeHero=document.querySelector('.cinematic-hero');
if(homeHero)initHeroAtmosphere(homeHero).catch(()=>{});
