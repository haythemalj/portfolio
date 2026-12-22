<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="robots" content="noindex, nofollow">
<title>Join the dashboard · AH Web Design</title>
<link rel="icon" href="/favicon.ico" sizes="48x48">
<link rel="apple-touch-icon" href="/apple-touch-icon.png">
<meta name="theme-color" content="#080808">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Outfit:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
*{box-sizing:border-box;margin:0;padding:0}
body{font-family:'Outfit',system-ui,sans-serif;background:radial-gradient(circle at top,rgba(229,0,0,.07),transparent 28%),#080808;color:#e6e6e6;min-height:100vh;display:grid;place-items:center;padding:20px}
.box{width:100%;max-width:420px;background:#161616;border:1px solid rgba(229,0,0,.18);border-radius:16px;padding:28px}
.brand{display:flex;align-items:center;gap:10px;margin-bottom:16px}
.brand img{width:76px;height:40px;object-fit:contain;filter:drop-shadow(0 0 14px rgba(229,0,0,.2))}
.brand span{font-family:'Bebas Neue',sans-serif;letter-spacing:.12em;font-size:1.05rem;color:#fff}
h1{font-family:'Bebas Neue',sans-serif;font-size:2rem;font-weight:400;letter-spacing:.04em;margin-bottom:6px;color:#fff}
p{color:#a3a3a3;font-size:.92rem;margin-bottom:18px}
label{display:block;font-size:.76rem;text-transform:uppercase;letter-spacing:.08em;color:#a3a3a3;margin:14px 0 6px;font-weight:600}
input{width:100%;padding:11px 12px;background:#0f0f0f;border:1px solid rgba(229,0,0,.18);border-radius:10px;color:#fff;font:inherit}
input:focus{outline:2px solid rgba(229,0,0,.6);border-color:transparent}
button{width:100%;margin-top:20px;padding:12px;border:0;border-radius:10px;background:#e50000;color:#fff;font:600 .95rem inherit;cursor:pointer}
.err{background:rgba(248,113,113,.08);color:#fca5a5;border:1px solid rgba(248,113,113,.3);padding:10px 12px;border-radius:10px;font-size:.88rem;margin-bottom:10px}
a:focus-visible,button:focus-visible,input:focus-visible{outline:2px solid #fff;outline-offset:3px}
@media(max-width:480px){.box{padding:22px 18px}h1{font-size:1.7rem}}
</style>
</head>
<body>
<form class="box" method="POST" action="{{ route('invite.accept', $token) }}">
  @csrf
  <div class="brand"><img src="/logo.png" alt="AH Web Design" width="76" height="40"><span>AH Web Design</span></div>
  <h1>Welcome, {{ $member->name }}</h1>
  <p>You've been invited to the AH Web Design dashboard as <strong style="color:#fff">{{ \App\Models\User::ROLES[$member->effectiveRole()] }}</strong>. Choose a password to finish. You'll log in with <strong style="color:#fff">{{ $member->email }}</strong>.</p>
  @if($errors->any())<div class="err">{{ $errors->first() }}</div>@endif
  <label for="password">Password</label>
  <input id="password" type="password" name="password" required minlength="8" autocomplete="new-password" autofocus>
  <label for="password_confirmation">Repeat password</label>
  <input id="password_confirmation" type="password" name="password_confirmation" required minlength="8" autocomplete="new-password">
  <button type="submit">Join the dashboard</button>
</form>
</body>
</html>
