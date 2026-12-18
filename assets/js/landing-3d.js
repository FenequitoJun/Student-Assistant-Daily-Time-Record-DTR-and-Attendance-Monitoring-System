(function(){
  var host=document.getElementById('landing-3d');
  if(!host||!window.THREE)return;
  var reduced=window.matchMedia&&window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var coarse=window.matchMedia&&window.matchMedia('(pointer: coarse)').matches;
  try{
    var THREE=window.THREE;
    var scene=new THREE.Scene();
    var camera=new THREE.PerspectiveCamera(38,1,.1,100);
    camera.position.set(0,0,8.4);
    var renderer=new THREE.WebGLRenderer({alpha:true,antialias:true,powerPreference:'low-power'});
    renderer.setPixelRatio(Math.min(window.devicePixelRatio||1,1.65));
    renderer.setSize(host.clientWidth||520,host.clientHeight||520);
    renderer.outputColorSpace=THREE.SRGBColorSpace;
    host.appendChild(renderer.domElement);
    if(host.previousElementSibling&&host.previousElementSibling.classList.contains('visual-fallback'))host.previousElementSibling.style.opacity='0';
    scene.add(new THREE.AmbientLight(0x9fc8ff,1.35));
    var key=new THREE.PointLight(0x68a9ff,32,18);key.position.set(3,3,4);scene.add(key);
    var rim=new THREE.PointLight(0x245bff,22,16);rim.position.set(-4,-2,-2);scene.add(rim);
    var rig=new THREE.Group();scene.add(rig);
    var coreGeo=new THREE.IcosahedronGeometry(1.18,5);
    var coreMat=new THREE.MeshPhysicalMaterial({color:0x1e5bb9,metalness:.34,roughness:.2,transmission:.24,thickness:1.1,clearcoat:1,clearcoatRoughness:.12,iridescence:.45,iridescenceIOR:1.3,transparent:true,opacity:.96});
    var core=new THREE.Mesh(coreGeo,coreMat);rig.add(core);
    var inner=new THREE.Mesh(new THREE.IcosahedronGeometry(.79,4),new THREE.MeshPhysicalMaterial({color:0x3988f5,metalness:.55,roughness:.23,emissive:0x0a347b,emissiveIntensity:.45,clearcoat:1}));rig.add(inner);
    var ringMat=new THREE.MeshPhysicalMaterial({color:0x8dc4ff,metalness:.72,roughness:.19,transparent:true,opacity:.82,clearcoat:1,emissive:0x1d5fc4,emissiveIntensity:.45});
    var ring1=new THREE.Mesh(new THREE.TorusGeometry(1.65,.035,12,180),ringMat);ring1.rotation.set(.85,.25,-.38);rig.add(ring1);
    var ring2=new THREE.Mesh(new THREE.TorusGeometry(1.92,.018,10,180),new THREE.MeshBasicMaterial({color:0x5aa7ff,transparent:true,opacity:.65}));ring2.rotation.set(1.2,-.5,.55);rig.add(ring2);
    var ring3=new THREE.Mesh(new THREE.TorusGeometry(1.35,.022,10,180),new THREE.MeshBasicMaterial({color:0xc2e0ff,transparent:true,opacity:.55}));ring3.rotation.set(.1,1.1,.3);rig.add(ring3);
    var knot=new THREE.Mesh(new THREE.TorusKnotGeometry(.82,.018,180,8,2,5),new THREE.MeshBasicMaterial({color:0x9dccff,transparent:true,opacity:.7}));knot.rotation.set(.7,.3,0);rig.add(knot);
    var count=coarse?360:680,positions=new Float32Array(count*3),sizes=new Float32Array(count);
    for(var i=0;i<count;i++){var radius=2.25+Math.random()*1.35,theta=Math.random()*Math.PI*2,phi=Math.acos(2*Math.random()-1);positions[i*3]=radius*Math.sin(phi)*Math.cos(theta);positions[i*3+1]=radius*Math.sin(phi)*Math.sin(theta);positions[i*3+2]=radius*Math.cos(phi);sizes[i]=Math.random();}
    var particleGeo=new THREE.BufferGeometry();particleGeo.setAttribute('position',new THREE.BufferAttribute(positions,3));
    var particleMat=new THREE.PointsMaterial({color:0x9bcaff,size:.022,transparent:true,opacity:.75,depthWrite:false,sizeAttenuation:true});
    var particles=new THREE.Points(particleGeo,particleMat);rig.add(particles);
    var mouse={x:0,y:0},target={x:0,y:0};
    if(!coarse&&!reduced){host.addEventListener('pointermove',function(e){var r=host.getBoundingClientRect();target.x=((e.clientX-r.left)/r.width-.5)*.55;target.y=((e.clientY-r.top)/r.height-.5)*.4;},{passive:true});host.addEventListener('pointerleave',function(){target.x=0;target.y=0;},{passive:true});}
    var clock=new THREE.Clock(),frame=0,visible=true;
    if('IntersectionObserver'in window){var io=new IntersectionObserver(function(entries){visible=entries[0].isIntersecting;});io.observe(host);}
    function resize(){var w=host.clientWidth||520,h=host.clientHeight||520;camera.aspect=w/h;camera.updateProjectionMatrix();renderer.setSize(w,h,false);}
    window.addEventListener('resize',resize,{passive:true});
    function animate(){if(!visible){frame=requestAnimationFrame(animate);return;}frame=requestAnimationFrame(animate);var t=clock.getElapsedTime();mouse.x+=(target.x-mouse.x)*.035;mouse.y+=(target.y-mouse.y)*.035;rig.rotation.y=(reduced?0:t*.12)+mouse.x;rig.rotation.x=(reduced?0:Math.sin(t*.22)*.08)+mouse.y;core.rotation.y=t*.045;inner.rotation.y=-t*.075;ring1.rotation.z+=reduced?0:.0018;ring2.rotation.x+=reduced?0:.0011;ring3.rotation.y-=reduced?0:.0015;knot.rotation.z+=reduced?0:.001;particles.rotation.y=reduced?0:-t*.018;particles.rotation.x=reduced?0:Math.sin(t*.12)*.08;renderer.render(scene,camera);}
    resize();if(reduced){renderer.render(scene,camera);}else{animate();}
    window.addEventListener('pagehide',function(){cancelAnimationFrame(frame);renderer.dispose();coreGeo.dispose();coreMat.dispose();particleGeo.dispose();particleMat.dispose();},{once:true});
  }catch(err){host.style.display='none';}
})();
