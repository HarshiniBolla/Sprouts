<?php
require __DIR__.'/config.php'; require_login();
$uid=(int)$_SESSION['user_id'];
$friends=$pdo->prepare("
  SELECT u.id,u.name,up.location_lat lat,up.location_lng lng
  FROM connections c
  JOIN users u ON u.id = IF(c.user_a=?, c.user_b, c.user_a)
  LEFT JOIN user_profiles up ON up.user_id=u.id
  WHERE c.user_a=? OR c.user_b=?
");
$friends->execute([$uid,$uid,$uid]); $network=$friends->fetchAll();
include __DIR__.'/header.php';
?>
<div class="card"><div class="card-body">
  <h5 class="mb-3">Your network around the world</h5>
  <div id="map" style="height:520px;border-radius:10px;"></div>
</div></div>
<script>
  const map=L.map('map'); 
  L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',{maxZoom:19,attribution:'&copy; OpenStreetMap'}).addTo(map);
  const friends=<?=json_encode($network)?>, pts=[];
  (friends||[]).forEach(f=>{
    if(f.lat && f.lng){ const ll=[parseFloat(f.lat),parseFloat(f.lng)];
      L.marker(ll).addTo(map).bindPopup(`<b>${f.name}</b>`); pts.push(ll);
    }
  });
  if(pts.length){ map.fitBounds(pts, {padding:[40,40]}); } else { map.setView([20,0],2); }
</script>
<?php include __DIR__.'/footer.php'; ?>
