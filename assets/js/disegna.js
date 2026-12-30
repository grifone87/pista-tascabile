/* Disegnatore di piste: stessi pezzi, stesse regole e stesso codice del costruttore del gioco (SlotTrack.cs, CodicePista.cs). */
(function(){
  var R=document.getElementById('disegna'); if(!R) return;
  var T=JSON.parse(document.getElementById('disegna-testi').textContent), lg=document.documentElement.lang;
  var ST=.345,R1=.3,R2=.5,A30=Math.PI/6,W=.198,RISE=.03,BRIDGE=.055,MAXY=.18,PEZZI='SXUDLRlr',ALFA='23456789ABCDEFGHJKLMNPQRSTUVWXYZ';
  var seq='XS', $=function(s){return R.querySelector(s)}, hyp=Math.hypot, tondo=function(v){return Math.floor(v+.5)};
  var curva=function(p){return 'LRlr'.indexOf(p)>=0}, raggio=function(p){return p==='L'||p==='R'?R1:R2}, verso=function(p){return p==='R'||p==='r'?1:-1}, sale=function(p){return p==='U'?RISE:p==='D'?-RISE:0};
  function passo(s,p){var a=s.h*A30; if(!curva(p)) return {x:s.x+Math.cos(a)*ST,z:s.z+Math.sin(a)*ST,h:s.h,y:s.y+sale(p)};
    var v=verso(p),r=raggio(p),cx=s.x-Math.sin(a)*r*v,cz=s.z+Math.cos(a)*r*v,b=a+v*A30; return {x:cx+Math.sin(b)*r*v,z:cz-Math.cos(b)*r*v,h:((s.h+v)%12+12)%12,y:s.y};}
  function punti(q,ds){var o=[],s={x:0,z:0,h:0,y:0},k,i,n,p,a,v,r,cx,cz,b;
    for(k=0;k<q.length;k++){p=q[k];a=s.h*A30;
      if(!curva(p)){n=tondo(ST/ds);for(i=0;i<n;i++)o.push({x:s.x+Math.cos(a)*ST*i/n,z:s.z+Math.sin(a)*ST*i/n,y:s.y+sale(p)*i/n});}
      else{v=verso(p);r=raggio(p);cx=s.x-Math.sin(a)*r*v;cz=s.z+Math.cos(a)*r*v;n=tondo(A30*r/ds);for(i=0;i<n;i++){b=a+v*A30*i/n;o.push({x:cx+Math.sin(b)*r*v,z:cz-Math.cos(b)*r*v,y:s.y});}}
      s=passo(s,p);} return o;}
  function esamina(q){var s={x:0,z:0,h:0,y:0},i,j; for(i=0;i<q.length;i++)s=passo(s,q[i]);
    var chiusa=q.length>=4&&hyp(s.x,s.z)<.004&&s.h===0&&Math.abs(s.y)<.001, P=punti(q,.02),n=P.length,ok=true,vicino=hyp(s.x,s.z)<.45&&Math.abs(s.y)<.001,lim=Math.pow(W*.97,2),salto=Math.max(18,Math.ceil(Math.PI*R1/.02)+1),x0=0,x1=0,z0=0,z1=0;
    P.forEach(function(p){if(p.y<-.001||p.y>MAXY+.001)ok=false;x0=Math.min(x0,p.x);x1=Math.max(x1,p.x);z0=Math.min(z0,p.z);z1=Math.max(z1,p.z);});
    for(i=0;i<n&&ok;i++)for(j=i+salto;j<n;j++){if((chiusa||vicino)&&n-j+i<salto)continue;if(Math.abs(P[i].y-P[j].y)>=BRIDGE)continue;var dx=P[i].x-P[j].x,dz=P[i].z-P[j].z;if(dx*dx+dz*dz<lim){ok=false;break;}}
    return {fine:s,chiusa:chiusa,ok:ok,box:[x0-W/2,x1+W/2,z0-W/2,z1+W/2]};}
  function chiudi(q){var a=esamina(q);if(a.chiusa)return q;if(!a.ok||a.fine.y>.001)return null;
    var key=function(s){return tondo(s.x*500)+','+tondo(s.z*500)+','+s.h},meta='0,0,0',fr=[[a.fine,'']],visti={},n=0,t0=Date.now(),d,max=22;visti[key(a.fine)]=1;
    for(d=0;d<max&&fr.length;d++){var nx=[];for(var f=0;f<fr.length;f++)for(var c=0;c<3;c++){var p='SRL'[c],s=passo(fr[f][0],p),k=key(s),w=fr[f][1]+p;
        if(k===meta){if(esamina(q+w).ok)return q+w;continue;} if(visti[k])continue; if(hyp(s.x,s.z)>(max-d)*ST+.05)continue; visti[k]=1;n++;nx.push([s,w]);}
      fr=nx;if(n>400000||Date.now()-t0>2500)break;} return null;}
  function codice(q){if(!q||q.length>255)return '';var b='',put=function(v,n){b+=v.toString(2).padStart(n,'0')},sum=q.length;put(q.length,8);
    for(var i=0;i<q.length;i++){var k=PEZZI.indexOf(q[i]);put(k,3);sum=(sum*31+k+7)&255;}put(sum,8);while(b.length%5)b+='0';
    var o='PT';for(i=0;i<b.length;i+=5){if((i/5)%4===0)o+='-';o+=ALFA[parseInt(b.substr(i,5),2)];}return o;}
  function leggi(c){c=(c||'').trim().toUpperCase().replace(/^PT/,'').replace(/[-\s]/g,'');var b='',i,k;for(i=0;i<c.length;i++){k=ALFA.indexOf(c[i]);if(k<0)return null;b+=k.toString(2).padStart(5,'0');}
    var pos=0,get=function(n){if(pos+n>b.length)return -1;var v=parseInt(b.substr(pos,n),2);pos+=n;return v},len=get(8),q='',sum=len;if(len<=0)return null;
    for(i=0;i<len;i++){k=get(3);if(k<0)return null;q+=PEZZI[k];sum=(sum*31+k+7)&255;}return get(8)===sum?q:null;}
  var num=function(v,d){return v.toLocaleString(lg,{minimumFractionDigits:d,maximumFractionDigits:d})}, f=function(s,o){return s.replace(/\{(\w+)\}/g,function(_,k){return o[k]})};
  function disegno(q,a){var s={x:0,z:0,h:0,y:0},t=[],k; for(k=0;k<q.length;k++){var n=passo(s,q[k]);t.push({p:q[k],a:s,b:n,y:(s.y+n.y)/2});s=n;}
    var m=.3,x0=a.box[0]-m,z0=a.box[2]-m,w=a.box[1]-a.box[0]+2*m,h=a.box[3]-a.box[2]+2*m,mw=2.4,mh=1.5;if(w<mw){x0-=(mw-w)/2;w=mw}if(h<mh){z0-=(mh-h)/2;h=mh}
    var d=function(e){var c=e.a.x.toFixed(4)+' '+e.a.z.toFixed(4),g=e.b.x.toFixed(4)+' '+e.b.z.toFixed(4);return curva(e.p)?'M'+c+'A'+raggio(e.p)+' '+raggio(e.p)+' 0 0 '+(verso(e.p)>0?1:0)+' '+g:'M'+c+'L'+g};
    var o='<defs><pattern id="d-griglia" width="1" height="1" patternUnits="userSpaceOnUse"><path d="M1 0H0V1" fill="none" stroke="#2f353d" stroke-width=".01"/></pattern></defs><rect x="'+x0+'" y="'+z0+'" width="'+w+'" height="'+h+'" fill="url(#d-griglia)"/>';
    t.slice().sort(function(u,v){return u.y-v.y}).forEach(function(e){var D=d(e),alto=e.y>.02;
      o+='<path d="'+D+'" fill="none" stroke="'+(alto?'#ffc23d':'#59616b')+'" stroke-width="'+(W*1.1)+'"/><path d="'+D+'" fill="none" stroke="'+(alto?'#3b4149':'#262b31')+'" stroke-width="'+W+'"/>';
      var g=e.a.h*A30,nx=-Math.sin(g),nz=Math.cos(g);
      [-.05,.05].forEach(function(l){var q1=(e.a.x+nx*l).toFixed(4)+' '+(e.a.z+nz*l).toFixed(4),g2=e.b.h*A30,q2=(e.b.x-Math.sin(g2)*l).toFixed(4)+' '+(e.b.z+Math.cos(g2)*l).toFixed(4),v=verso(e.p),rr=raggio(e.p)-v*l;
        if(e.p==='X'){var mm=(e.b.x-Math.sin(g2)*-l).toFixed(4)+' '+(e.b.z+Math.cos(g2)*-l).toFixed(4);o+='<path d="M'+q1+'L'+mm+'" stroke="#ff6a2b" stroke-width=".01" fill="none"/>';}
        o+='<path d="M'+q1+(curva(e.p)?'A'+rr+' '+rr+' 0 0 '+(v>0?1:0)+' ':'L')+q2+'" stroke="#aeb6bf" stroke-width=".01" fill="none"/>';});
      o+='<path d="M'+(e.a.x+nx*W/2)+' '+(e.a.z+nz*W/2)+'L'+(e.a.x-nx*W/2)+' '+(e.a.z-nz*W/2)+'" stroke="#0f1113" stroke-width=".008"/>';if(e===t[0])o+='<rect y="'+(-W/2)+'" width=".04" height="'+W+'" fill="#fff"/>';});
    if(!a.chiusa){var e=a.fine;o+='<g transform="translate('+e.x+' '+e.z+') rotate('+e.h*30+')"><path d="M.04-.07L.17 0 .04.07Z" fill="#ff6a2b"/></g>';}
    var v=$('svg.d-pista');v.setAttribute('viewBox',[x0,z0,w,h].join(' '));v.innerHTML=o;}
  function mostra(msg){var a=esamina(seq),len=0,n={},i;for(i=0;i<seq.length;i++){var p=seq[i];len+=curva(p)?A30*raggio(p):ST;n[p]=(n[p]||0)+1;}
    disegno(seq,a);$('.d-lung').textContent=num(len,1)+' m';$('.d-spazio').textContent=num(a.box[1]-a.box[0],2)+' × '+num(a.box[3]-a.box[2],2)+' m';$('.d-n').textContent=seq.length;
    $('.d-stato').textContent=a.chiusa?T.chiusa:f(T.aperta,{m:num(hyp(a.fine.x,a.fine.z),1)});$('.d-stato').className='d-stato'+(a.chiusa?' si':'');
    $('.d-lista').innerHTML=[['S',T.S],['X',T.X],['LR',T.LR],['lr',T.lr],['U',T.U],['D',T.D]].map(function(e){var c=0;for(var j=0;j<e[0].length;j++)c+=n[e[0][j]]||0;return c?'<li><b>'+c+'</b> '+e[1]+'</li>':''}).join('');
    $('.d-cod').value=codice(seq);document.querySelectorAll('a.d-guida').forEach(function(l){var u=new URL(l.href);u.searchParams.set('pista',codice(seq));u.searchParams.set('lg',lg);l.href=u.href;});$('.d-msg').textContent=msg||'';$('[data-f=togli]').disabled=seq.length<2;
    $('svg.d-pista').setAttribute('aria-label',f(T.aria,{n:seq.length,m:num(len,1),s:a.chiusa?T.chiusa:T.ape}));}
  function aggiungi(p){if(esamina(seq).chiusa)return mostra(T.gia);if(seq.length>=255)return mostra(T.troppi);var a=esamina(seq+p);if(!a.ok)return mostra(p==='D'&&esamina(seq).fine.y<.001?T.terra:p==='U'?T.alto:T.tocca);seq+=p;mostra(a.chiusa?T.fatta:'');}
  function carica(c){var q=leggi(c);if(!q||!esamina(q).ok)return false;seq=q;mostra('');return true;}
  R.addEventListener('click',function(ev){var b=ev.target.closest('button');if(!b)return;if(b.dataset.p)return aggiungi(b.dataset.p);
    switch(b.dataset.f){
      case 'togli':seq=seq.slice(0,-1);mostra('');break;
      case 'capo':seq='XS';mostra('');break;
      case 'chiudi':var a=esamina(seq);if(a.chiusa)return mostra(T.gia);if(a.fine.y>.001)return mostra(T.giu);var c=chiudi(seq);if(!c)return mostra(T.nochiude);var n=c.length-seq.length;seq=c;mostra(f(T.chiuso,{n:n}));break;
      case 'link':var u=location.href.split('#')[0]+'#'+codice(seq);if(navigator.clipboard)navigator.clipboard.writeText(u).then(function(){mostra(T.copiato)},function(){mostra(u)});else mostra(u);break;
      case 'apri':mostra(carica($('.d-cod').value)?'':T.codno);break;
      case 'stampa':window.print();}});
  $('.d-cod').addEventListener('keydown',function(e){if(e.key==='Enter'){e.preventDefault();$('[data-f=apri]').click();}});
  document.addEventListener('click',function(e){var a=e.target.closest('a[data-pista]');if(a&&carica(a.dataset.pista)){e.preventDefault();R.scrollIntoView({block:'start'});$('.d-stato').focus({preventScroll:true});}});
  addEventListener('hashchange',function(){if(/^#PT/i.test(location.hash))carica(location.hash.slice(1));});
  R.hidden=false; if(!(/^#PT/i.test(location.hash)&&carica(location.hash.slice(1))))mostra('');
  window.disegnaPista={codice:codice,leggi:leggi,chiudi:chiudi,esamina:esamina};
})();
