<?php
require_once __DIR__.'/../includes/bootstrap.php'; require_admin(); $pdo=getPDO(); $error=''; $success='';
if($_SERVER['REQUEST_METHOD']==='POST') { verify_csrf(); try {
 $lat=filter_var($_POST['latitude']??'',FILTER_VALIDATE_FLOAT); $lon=filter_var($_POST['longitude']??'',FILTER_VALIDATE_FLOAT); $radius=(int)($_POST['radius']??100);
 if($lat===false||$lon===false||$lat < -90||$lat>90||$lon < -180||$lon>180) throw new RuntimeException('Capture valid GPS coordinates while physically at RTS Venue.');
 if($radius<25||$radius>500) throw new RuntimeException('Allowed radius must be between 25 and 500 meters.');
 $q=$pdo->prepare('UPDATE workplace_settings SET latitude=?,longitude=?,allowed_radius_m=?,updated_by=? WHERE setting_id=1'); $q->execute([$lat,$lon,$radius,(int)$_SESSION['user_id']]);
 log_action($pdo,(int)$_SESSION['user_id'],'Updated official RTS Venue geofence settings'); $success='Venue location saved.';
 } catch(Throwable $e){$error=$e->getMessage();} }
$w=$pdo->query('SELECT * FROM workplace_settings WHERE setting_id=1')->fetch(PDO::FETCH_ASSOC); $bucket=(int)floor(time()/60); $token=substr(hash_hmac('sha256',(string)$bucket,$w['qr_secret']),0,12);
page_start('Workplace Verification'); ?>
<link rel="stylesheet" href="<?=APP_BASE_URL?>/assets/css/phase5.css">
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="">
<style>
#venueMap{height:440px;width:100%;border-radius:12px;border:1px solid #d1d5db;z-index:1}
.map-help{font-size:.92rem;color:#64748b}.location-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:12px}.radius-row{display:flex;align-items:center;gap:14px;flex-wrap:wrap}.radius-row input{flex:1;min-width:180px}.map-legend{display:flex;gap:16px;flex-wrap:wrap;font-size:.9rem;margin:.6rem 0}.legend-dot{display:inline-block;width:12px;height:12px;border-radius:50%;margin-right:6px}
</style>
<section class="card">
 <div class="p4-head"><div><h1>Workplace GPS / QR Settings</h1><p class="muted">Set the official attendance boundary for all student assistants.</p></div><a href="dashboard.php">Dashboard</a></div>
 <?php if($error):?><div class="notice error"><?=e($error)?></div><?php endif;?><?php if($success):?><div class="notice success"><?=e($success)?></div><?php endif;?>
 <h2><?=e($w['venue_name'])?></h2>
 <p class="muted">Use the map to position the venue marker. The circle shows the allowed attendance radius.</p>
 <div class="map-legend"><span><i class="legend-dot" style="background:#2563eb"></i>Venue center</span><span><i class="legend-dot" style="background:rgba(22,163,74,.35);border:1px solid #16a34a"></i>Allowed attendance area</span></div>
 <div id="venueMap" role="application" aria-label="Map for setting the RTS Venue attendance location"></div>
 <p id="mapStatus" class="map-help">Loading map… Click anywhere on the map or drag the marker to set the venue center.</p>
 <form method="post" id="venueForm" class="p4-form">
  <input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>">
  <div class="location-grid">
   <div><label for="lat">Latitude</label><input id="lat" name="latitude" type="number" step="any" required value="<?=e($w['latitude']??'')?>"></div>
   <div><label for="lon">Longitude</label><input id="lon" name="longitude" type="number" step="any" required value="<?=e($w['longitude']??'')?>"></div>
  </div>
  <label for="radius">Allowed radius: <strong><span id="radiusValue"><?=(int)$w['allowed_radius_m']?></span> meters</strong></label>
  <div class="radius-row"><input id="radius" name="radius" type="range" min="25" max="500" step="5" value="<?=(int)$w['allowed_radius_m']?>"><input id="radiusNumber" type="number" min="25" max="500" step="5" value="<?=(int)$w['allowed_radius_m']?>" style="max-width:130px"></div>
  <div class="radius-row"><button type="button" id="capture">Use this device's current location</button><button type="submit">Save venue location and radius</button></div>
 </form>
 <p id="gpsMsg" class="map-help">For accurate setup, open this page on a device physically at RTS Venue and allow precise location access. Geolocation requires HTTPS or localhost.</p>
 <hr><h2>Live attendance QR code</h2><p>Display this screen at RTS Venue. Students must scan the current QR code and pass GPS verification.</p>
 <div id="venueQr" style="width:220px;height:220px;margin:1rem auto"></div>
 <p style="text-align:center;font-size:1.4rem;letter-spacing:.15em"><strong><?=e($token)?></strong></p>
 <p class="muted">The QR token changes every minute. Keep this page open on a display at the venue.</p>
</section>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script>
(()=>{
 const latInput=document.getElementById('lat'),lonInput=document.getElementById('lon'),radius=document.getElementById('radius'),radiusNumber=document.getElementById('radiusNumber'),radiusValue=document.getElementById('radiusValue'),status=document.getElementById('mapStatus');
 const savedLat=<?=json_encode($w['latitude']===null?null:(float)$w['latitude'])?>,savedLon=<?=json_encode($w['longitude']===null?null:(float)$w['longitude'])?>;
 const hasSaved=Number.isFinite(savedLat)&&Number.isFinite(savedLon);
 const initial=hasSaved?[savedLat,savedLon]:[10.7202,122.5621];
 const map=L.map('venueMap').setView(initial,hasSaved?18:13);
 L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',{maxZoom:20,attribution:'&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>'}).addTo(map);
 let marker=null,circle=null;
 function validPoint(){const a=Number(latInput.value),b=Number(lonInput.value);return latInput.value!==''&&lonInput.value!==''&&Number.isFinite(a)&&Number.isFinite(b)&&a>=-90&&a<=90&&b>=-180&&b<=180?[a,b]:null;}
 function draw(){const point=validPoint();const r=Math.max(25,Math.min(500,Number(radius.value)||100));radiusValue.textContent=r;radiusNumber.value=r;if(!point){status.textContent='Choose a venue point on the map or capture GPS to display the boundary.';return;}if(!marker){marker=L.marker(point,{draggable:true}).addTo(map);marker.on('dragend',()=>setPoint(marker.getLatLng().lat,marker.getLatLng().lng,false));}else marker.setLatLng(point);if(!circle)circle=L.circle(point,{radius:r,color:'#16a34a',weight:2,fillColor:'#22c55e',fillOpacity:.22}).addTo(map);else circle.setLatLng(point).setRadius(r);status.textContent='Venue center: '+point[0].toFixed(7)+', '+point[1].toFixed(7)+' · Allowed radius: '+r+' meters.';}
 function setPoint(a,b,pan=true){latInput.value=a.toFixed(7);lonInput.value=b.toFixed(7);draw();if(pan)map.setView([a,b],18);}
 map.on('click',e=>setPoint(e.latlng.lat,e.latlng.lng));latInput.addEventListener('input',draw);lonInput.addEventListener('input',draw);
 radius.addEventListener('input',()=>{radiusNumber.value=radius.value;draw();});radiusNumber.addEventListener('input',()=>{if(radiusNumber.value!==''){radius.value=Math.max(25,Math.min(500,Number(radiusNumber.value)));draw();}});
 if(hasSaved){setPoint(savedLat,savedLon,false);}else{status.textContent='No venue coordinates saved yet. Capture GPS at RTS Venue or click its location on the map. The initial map view is only an approximate Iloilo City view, not a saved venue coordinate.';}
 document.getElementById('capture').addEventListener('click',()=>{const m=document.getElementById('gpsMsg');m.textContent='Requesting precise device location…';if(!navigator.geolocation){m.textContent='Geolocation is not supported by this browser.';return;}navigator.geolocation.getCurrentPosition(p=>{setPoint(p.coords.latitude,p.coords.longitude);m.textContent='Location captured (estimated accuracy ±'+Math.round(p.coords.accuracy)+' m). Confirm the marker is at RTS Venue before saving.';},e=>m.textContent='Could not get location: '+e.message,{enableHighAccuracy:true,timeout:20000,maximumAge:0});});
 if(window.QRCode)new QRCode(document.getElementById('venueQr'),{text:<?=json_encode($token)?>,width:220,height:220});
 setTimeout(()=>location.reload(),60000);
})();
</script>
<?php page_end();?>