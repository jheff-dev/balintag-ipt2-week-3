<?php
function api_request(string $url, ?array $data = null): array {
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 10);
    if ($data !== null) {
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    }
    $body   = curl_exec($ch);
    $status = curl_getinfo($ch, CURLINFO_HTTP_CODE); // 0 = never reached server
    curl_close($ch);
    return [$status, $body];
}

function h($v) { return htmlspecialchars((string)$v); }

function page_head(string $title): void { ?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= h($title) ?></title>
<style>
* { box-sizing: border-box; }

/* ===== Animated background ===== */
body {
  margin: 0;
  padding: 40px 20px;
  min-height: 100vh;
  font-family: "Segoe UI", Arial, sans-serif;
  background: linear-gradient(135deg, #1e3c72, #2a5298, #6a11cb, #2a5298, #1e3c72);
  background-size: 400% 400%;
  animation: bgShift 16s ease infinite;
  overflow-x: hidden;
}

/* ===== Spinning 3D cubes (background only, never clickable) ===== */
.scene {
  position: fixed; inset: 0; z-index: 0;
  pointer-events: none; overflow: hidden;
  perspective: 900px;
}
.cube {
  --s: 80px;
  position: absolute;
  width: var(--s); height: var(--s);
  transform-style: preserve-3d;
  pointer-events: none;
  animation: cubeSpin 14s ease-in-out infinite;
}
.cube span {
  position: absolute;
  width: var(--s); height: var(--s);
  pointer-events: none;
  border: 2px solid rgba(255, 255, 255, .55);
  background: rgba(255, 255, 255, .08);
  box-shadow: inset 0 0 22px rgba(255, 255, 255, .3), 0 0 14px rgba(255, 255, 255, .25);
}
.cube span:nth-child(1) { transform: translateZ(calc(var(--s) / 2)); }
.cube span:nth-child(2) { transform: rotateY(90deg)  translateZ(calc(var(--s) / 2)); }
.cube span:nth-child(3) { transform: rotateY(180deg) translateZ(calc(var(--s) / 2)); }
.cube span:nth-child(4) { transform: rotateY(-90deg) translateZ(calc(var(--s) / 2)); }
.cube span:nth-child(5) { transform: rotateX(90deg)  translateZ(calc(var(--s) / 2)); }
.cube span:nth-child(6) { transform: rotateX(-90deg) translateZ(calc(var(--s) / 2)); }
.cube.c1 { top: 10%; left: 4%;  --s: 90px;  animation-duration: 15s; }
.cube.c2 { top: 62%; right: 5%; --s: 120px; animation-duration: 19s; animation-direction: reverse; }
.cube.c3 { top: 78%; left: 8%;  --s: 60px;  animation-duration: 11s; }
.cube.c4 { top: 18%; right: 9%; --s: 50px;  animation-duration: 9s; }

/* ===== Floating card (flat, so clicks always work) ===== */
.container {
  position: relative; z-index: 10;
  max-width: 1000px; margin: 0 auto;
  background: #fff;
  border-radius: 20px;
  padding: 30px;
  box-shadow: 0 1px 0 #ccc, 0 5px 0 #bbb, 0 10px 0 #aaa, 0 30px 50px rgba(0, 0, 0, .5);
  animation: cardIn 1s cubic-bezier(.2, .8, .2, 1) backwards,
             cardFloat 7s ease-in-out 1s infinite;
}

/* ===== 3D title ===== */
h1 {
  margin: 0 0 15px;
  font-size: 40px;
  color: #2a5298;
  display: inline-block;
  text-shadow: 1px 1px 0 #1e3c72, 2px 2px 0 #1e3c72, 3px 3px 0 #1e3c72, 4px 4px 8px rgba(0, 0, 0, .4);
  animation: titleSwing 6s ease-in-out infinite;
}

.count {
  display: inline-block;
  padding: 6px 16px; margin-bottom: 20px;
  background: #eef3ff; color: #2a5298;
  font-weight: bold; border-radius: 20px;
  box-shadow: inset 2px 2px 5px rgba(0, 0, 0, .15), inset -2px -2px 5px #fff;
  animation: badgePulse 2.2s ease-in-out infinite;
}

/* ===== 3D buttons with shine ===== */
.btn {
  position: relative; z-index: 20; overflow: hidden;
  display: inline-block;
  padding: 12px 26px; margin: 0 10px 22px 0;
  background: #ff7b00; color: #fff;
  font-family: inherit; font-weight: bold; font-size: 16px; line-height: 1.2;
  text-decoration: none; border: 0; border-radius: 10px; cursor: pointer;
  box-shadow: 0 6px 0 #b35500, 0 10px 15px rgba(0, 0, 0, .35);
  transition: transform .15s, box-shadow .15s;
}
.btn::after {
  content: ""; position: absolute; top: 0; left: -75%;
  width: 50%; height: 100%;
  pointer-events: none;
  background: linear-gradient(120deg, transparent, rgba(255, 255, 255, .6), transparent);
  transform: skewX(-20deg);
  animation: shine 3.2s ease-in-out infinite;
}
.btn:hover  { transform: translateY(-3px); box-shadow: 0 9px 0 #b35500, 0 15px 20px rgba(0, 0, 0, .35); }
.btn:active { transform: translateY(5px);  box-shadow: 0 1px 0 #b35500, 0 3px 6px rgba(0, 0, 0, .35); }
.btn.blue { background: #2a5298; box-shadow: 0 6px 0 #1a3566, 0 10px 15px rgba(0, 0, 0, .35); }
.btn.blue:hover  { box-shadow: 0 9px 0 #1a3566, 0 15px 20px rgba(0, 0, 0, .35); }
.btn.blue:active { box-shadow: 0 1px 0 #1a3566, 0 3px 6px rgba(0, 0, 0, .35); }

/* aligned button row */
.actions {
  display: flex; flex-wrap: wrap; gap: 16px;
  align-items: center; margin-top: 24px;
}
.actions .btn { margin: 0; }

/* ===== Table ===== */
table { width: 100%; border-collapse: separate; border-spacing: 0 10px; }
th {
  padding: 14px;
  background: linear-gradient(#3a6fd8, #2a5298);
  color: #fff; text-align: left;
  text-shadow: 1px 1px 2px rgba(0, 0, 0, .4);
}
th:first-child { border-radius: 12px 0 0 12px; }
th:last-child  { border-radius: 0 12px 12px 0; }
td { padding: 14px; background: #f7f9ff; transition: background .2s; }
tr.row td:first-child { border-radius: 12px 0 0 12px; }
tr.row td:last-child  { border-radius: 0 12px 12px 0; }
tr.row {
  box-shadow: 0 4px 8px rgba(0, 0, 0, .2);
  animation: rowIn .7s cubic-bezier(.2, .8, .2, 1) backwards;
  transition: transform .15s ease-out, box-shadow .2s;
}
tr.row:nth-child(2)  { animation-delay: .10s; }
tr.row:nth-child(3)  { animation-delay: .18s; }
tr.row:nth-child(4)  { animation-delay: .26s; }
tr.row:nth-child(5)  { animation-delay: .34s; }
tr.row:nth-child(6)  { animation-delay: .42s; }
tr.row:nth-child(7)  { animation-delay: .50s; }
tr.row:nth-child(8)  { animation-delay: .58s; }
tr.row:nth-child(9)  { animation-delay: .66s; }
tr.row:nth-child(10) { animation-delay: .74s; }
tr.row:nth-child(11) { animation-delay: .82s; }
tr.row:hover { box-shadow: 0 14px 24px rgba(0, 0, 0, .4); }
tr.row:hover td { background: #e3ecff; }
td a { color: #2a5298; font-weight: bold; text-decoration: none; }
td a:hover { color: #ff7b00; text-decoration: underline; }

/* ===== Post cards ===== */
.post {
  background: #f7f9ff;
  border-left: 8px solid #2a5298;
  border-radius: 14px;
  padding: 18px 22px; margin-bottom: 18px;
  box-shadow: 0 5px 0 #c9d6f2, 0 10px 18px rgba(0, 0, 0, .2);
  animation: rowIn .7s cubic-bezier(.2, .8, .2, 1) backwards;
  transition: transform .15s ease-out, box-shadow .2s;
}
.post:nth-child(3)  { animation-delay: .10s; }
.post:nth-child(4)  { animation-delay: .18s; }
.post:nth-child(5)  { animation-delay: .26s; }
.post:nth-child(6)  { animation-delay: .34s; }
.post:nth-child(7)  { animation-delay: .42s; }
.post:nth-child(8)  { animation-delay: .50s; }
.post:nth-child(9)  { animation-delay: .58s; }
.post:nth-child(10) { animation-delay: .66s; }
.post:nth-child(11) { animation-delay: .74s; }
.post:nth-child(12) { animation-delay: .82s; }
.post:hover { box-shadow: 0 8px 0 #c9d6f2, 0 18px 28px rgba(0, 0, 0, .3); }
.post h3 { margin: 0 0 8px; color: #1e3c72; text-transform: capitalize; }
.post p  { margin: 0; color: #444; line-height: 1.6; }

/* ===== Form ===== */
label { display: block; margin: 14px 0 6px; font-weight: bold; color: #2a5298; }
input[type=text], textarea, select {
  position: relative; z-index: 20;
  width: 100%; padding: 12px 14px;
  font-size: 16px; font-family: inherit;
  border: 2px solid #c9d6f2; border-radius: 10px;
  background: #f7f9ff;
  box-shadow: inset 3px 3px 6px rgba(0, 0, 0, .12);
  transition: border-color .2s, box-shadow .2s;
}
input:focus, textarea:focus, select:focus {
  outline: none; border-color: #ff7b00;
  box-shadow: inset 3px 3px 6px rgba(0, 0, 0, .12), 0 8px 16px rgba(255, 123, 0, .3);
}

/* ===== Messages ===== */
.success, .error {
  margin: 20px 0; padding: 16px 20px;
  border-radius: 12px; font-weight: bold;
  box-shadow: 0 5px 0 rgba(0, 0, 0, .15), 0 10px 18px rgba(0, 0, 0, .2);
}
.success {
  background: #e6f9ec; color: #14663a; border-left: 8px solid #1fa65a;
  animation: flipIn .8s cubic-bezier(.2, .8, .2, 1) backwards;
}
.error {
  background: #fdeaea; color: #8a1c1c; border-left: 8px solid #d62f2f;
  animation: shake .5s ease backwards;
}
pre {
  background: #1e2a44; color: #9dffb0;
  padding: 16px; border-radius: 10px;
  overflow-x: auto; margin: 10px 0 0;
  box-shadow: inset 0 4px 10px rgba(0, 0, 0, .5);
}

/* ===== Keyframes ===== */
@keyframes bgShift {
  0%   { background-position: 0% 50%; }
  50%  { background-position: 100% 50%; }
  100% { background-position: 0% 50%; }
}
@keyframes cubeSpin {
  0%   { transform: translateY(0)     rotateX(0deg)   rotateY(0deg); }
  50%  { transform: translateY(-40px) rotateX(180deg) rotateY(180deg); }
  100% { transform: translateY(0)     rotateX(360deg) rotateY(360deg); }
}
@keyframes cardIn {
  from { opacity: 0; transform: translateY(60px) scale(.94); }
  to   { opacity: 1; transform: translateY(0) scale(1); }
}
@keyframes cardFloat {
  0%, 100% { transform: translateY(0); }
  50%      { transform: translateY(-8px); }
}
@keyframes titleSwing {
  0%, 100% { transform: perspective(700px) rotateY(-8deg); }
  50%      { transform: perspective(700px) rotateY(8deg); }
}
@keyframes badgePulse {
  0%, 100% { transform: scale(1); }
  50%      { transform: scale(1.08); }
}
@keyframes shine {
  0%        { left: -75%; }
  60%, 100% { left: 130%; }
}
@keyframes rowIn {
  from { opacity: 0; transform: perspective(800px) rotateX(-70deg) translateX(-40px); }
  to   { opacity: 1; transform: perspective(800px) rotateX(0) translateX(0); }
}
@keyframes flipIn {
  from { opacity: 0; transform: perspective(800px) rotateY(-90deg); }
  to   { opacity: 1; transform: perspective(800px) rotateY(0); }
}
@keyframes shake {
  0%, 100% { transform: translateX(0); }
  20% { transform: translateX(-10px); }
  40% { transform: translateX(10px); }
  60% { transform: translateX(-6px); }
  80% { transform: translateX(6px); }
}

@media (prefers-reduced-motion: reduce) {
  * { animation: none !important; transition: none !important; }
}
</style>
</head>
<body>
<div class="scene" aria-hidden="true">
  <?php foreach (['c1', 'c2', 'c3', 'c4'] as $c): ?>
    <div class="cube <?= $c ?>"><span></span><span></span><span></span><span></span><span></span><span></span></div>
  <?php endforeach; ?>
</div>
<div class="container">
<h1><?= h($title) ?></h1>
<?php }

function page_foot(): void { ?>
</div>
<script>
// 3D tilt: rows and post cards follow the mouse
document.querySelectorAll('tr.row, .post').forEach(function (el) {
  el.addEventListener('mousemove', function (e) {
    var r = el.getBoundingClientRect();
    var x = (e.clientX - r.left) / r.width - 0.5;
    var y = (e.clientY - r.top) / r.height - 0.5;
    el.style.transform = 'perspective(800px) rotateX(' + (-y * 8) + 'deg) rotateY(' + (x * 8) +
                         'deg) translateY(-3px)';
  });
  el.addEventListener('mouseleave', function () { el.style.transform = ''; });
});
</script>
</body>
</html>
<?php }

function fail(string $msg, string $backUrl = 'users.php'): void {
    page_head('Oops!');
    echo '<div class="error">' . h($msg) . '</div>';
    echo '<div class="actions"><a class="btn blue" href="' . h($backUrl) . '">Back to users</a></div>';
    page_foot();
    exit;
}