sned me full code of file
9:22 PM
Orchestrated file creation and code delivery preparation

html
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>BookVault — Online Library System</title>
<style>
:root {
  --bg:       #0f1117;
  --surface:  #1a1d27;
  --border:   #2a2d3e;
  --accent:   #c9a84c;
  --accent2:  #e8c97a;
  --text:     #e8e6df;
  --muted:    #7a7a8c;
  --ok:       #3ecf8e;
  --err:      #ff6b6b;
  --radius:   10px;
  --font:     'Georgia', serif;
  --mono:     'Courier New', monospace;
}

*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

body { font-family: var(--font); background: var(--bg); color: var(--text); min-height: 100vh; }

.page { display: none; }
.page.active { display: flex; }

/* HOME PAGE */
#home-page.active {
  flex-direction: column;
  min-height: 100vh;
  background: linear-gradient(135deg, #0f1117 0%, #1a1520 50%, #0f1117 100%);
}

.home-navbar {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 1.2rem 2rem;
  background: rgba(26, 29, 39, 0.8);
  border-bottom: 1px solid var(--border);
  backdrop-filter: blur(10px);
}

.home-brand {
  font-size: 1.3rem;
  color: var(--accent2);
  letter-spacing: 0.05em;
  font-weight: bold;
}

.brand-icon-home {
  font-size: 1.6rem;
  margin-right: 0.5rem;
  display: inline-block;
}

.home-links {
  display: flex;
  gap: 1.5rem;
  align-items: center;
}

.home-link {
  color: var(--text);
  text-decoration: none;
  font-size: 0.95rem;
  transition: color 0.2s;
  cursor: pointer;
}

.home-link:hover {
  color: var(--accent2);
}

.btn-login-nav {
  background: var(--accent);
  color: #0f1117;
  padding: 0.5rem 1rem;
  border-radius: 6px;
  text-decoration: none;
  font-weight: bold;
  font-size: 0.9rem;
  cursor: pointer;
  border: none;
  transition: background 0.2s;
}

.btn-login-nav:hover {
  background: var(--accent2);
}

/* HERO */
.hero {
  flex: 1;
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 2rem;
  text-align: center;
}

.hero-content {
  max-width: 700px;
}

.hero-icon {
  font-size: 4rem;
  margin-bottom: 1rem;
  display: block;
}

.hero h1 {
  font-size: 3rem;
  color: var(--accent2);
  margin-bottom: 0.5rem;
  letter-spacing: 0.02em;
}

.hero p {
  font-size: 1.2rem;
  color: var(--muted);
  margin-bottom: 2rem;
  letter-spacing: 0.01em;
}

.btn-get-started {
  background: var(--accent);
  color: #0f1117;
  padding: 1rem 2.5rem;
  border-radius: 6px;
  font-size: 1rem;
  font-weight: bold;
  border: none;
  cursor: pointer;
  transition: background 0.2s, transform 0.1s;
  font-family: var(--font);
  letter-spacing: 0.05em;
  display: inline-block;
}

.btn-get-started:hover {
  background: var(--accent2);
}

.btn-get-started:active {
  transform: scale(0.98);
}

/* FEATURES */
.features {
  padding: 3rem 2rem;
  background: rgba(26, 29, 39, 0.5);
  border-top: 1px solid var(--border);
}

.features-container {
  max-width: 900px;
  margin: 0 auto;
}

.features-title {
  text-align: center;
  font-size: 1.8rem;
  color: var(--accent2);
  margin-bottom: 2.5rem;
  letter-spacing: 0.02em;
}

.features-grid {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 1.5rem;
}

.feature-card {
  background: var(--surface);
  border: 1px solid var(--border);
  border-radius: var(--radius);
  padding: 1.8rem 1.5rem;
  text-align: center;
  transition: border-color 0.2s;
}

.feature-card:hover {
  border-color: var(--accent);
}

.feature-icon {
  font-size: 2.5rem;
  margin-bottom: 1rem;
  display: block;
}

.feature-title {
  font-size: 1.1rem;
  color: var(--accent2);
  margin-bottom: 0.7rem;
  letter-spacing: 0.02em;
}

.feature-desc {
  font-size: 0.9rem;
  color: var(--muted);
  line-height: 1.6;
}

/* LOGIN PAGE */
.login-wrap {
  width: 100%;
  max-width: 380px;
  background: var(--surface);
  border: 1px solid var(--border);
  border-top: 3px solid var(--accent);
  border-radius: var(--radius);
  padding: 2.5rem 2rem;
  box-shadow: 0 20px 60px rgba(0,0,0,.5);
}

#login-page.active {
  align-items: center;
  justify-content: center;
  min-height: 100vh;
  background: radial-gradient(ellipse at 60% 40%, #1e1a0e 0%, #0f1117 70%);
}

.login-brand {
  text-align: center;
  margin-bottom: 1.8rem;
}

.brand-icon {
  font-size: 2rem;
  color: var(--accent);
  display: block;
  margin-bottom: 0.5rem;
}

.login-brand h1 {
  font-size: 1.9rem;
  letter-spacing: .04em;
  color: var(--accent2);
  margin: .3rem 0 .2rem;
}

.login-brand p {
  color: var(--muted);
  font-size: .85rem;
  letter-spacing: .08em;
  text-transform: uppercase;
}

.alert {
  border-radius: 6px;
  padding: .75rem 1rem;
  font-size: .88rem;
  margin-bottom: 1.2rem;
  border-left: 3px solid;
}

.alert-error {
  background: rgba(255,107,107,.12);
  border-color: var(--err);
  color: var(--err);
}

.alert-success {
  background: rgba(62,207,142,.12);
  border-color: var(--ok);
  color: var(--ok);
}

.login-form {
  display: flex;
  flex-direction: column;
  gap: 1.1rem;
}

.field {
  display: flex;
  flex-direction: column;
  gap: .4rem;
}

.field label {
  font-size: .8rem;
  text-transform: uppercase;
  letter-spacing: .08em;
  color: var(--muted);
}

.field input {
  background: #12151f;
  border: 1px solid var(--border);
  border-radius: 6px;
  color: var(--text);
  font-family: var(--font);
  font-size: .95rem;
  padding: .7rem .9rem;
  transition: border-color .2s;
  outline: none;
  width: 100%;
}

.field input:focus {
  border-color: var(--accent);
}

.btn-login {
  margin-top: .4rem;
  padding: .8rem;
  background: var(--accent);
  color: #0f1117;
  font-family: var(--font);
  font-size: .95rem;
  font-weight: bold;
  letter-spacing: .05em;
  border: none;
  border-radius: 6px;
  cursor: pointer;
  transition: background .2s, transform .1s;
  width: 100%;
}

.btn-login:hover {
  background: var(--accent2);
}

.btn-login:active {
  transform: scale(.98);
}

.hint {
  text-align: center;
  color: var(--muted);
  font-size: .78rem;
  margin-top: 1rem;
  font-family: var(--mono);
}

.hint code {
  color: var(--accent);
}

.back-btn {
  text-align: center;
  margin-top: 1.5rem;
}

.back-btn a {
  color: var(--muted);
  text-decoration: none;
  font-size: 0.9rem;
  cursor: pointer;
  transition: color 0.2s;
}

.back-btn a:hover {
  color: var(--accent);
}

/* FOOTER */
.footer {
  text-align: center;
  padding: 2rem;
  border-top: 1px solid var(--border);
  color: var(--muted);
  font-size: 0.85rem;
}

@media (max-width: 768px) {
  .hero h1 { font-size: 2rem; }
  .hero p { font-size: 1rem; }
  .features-grid { grid-template-columns: 1fr; }
  .home-links { flex-direction: column; gap: 0.8rem; }
}
</style>
</head>
<body>

<!-- HOME PAGE -->
<div id="home-page" class="page active">
  <div class="home-navbar">
    <div class="home-brand">
      <span class="brand-icon-home">📚</span>BookVault
    </div>
    <div class="home-links">
      <a class="home-link" href="#about">About</a>
      <a class="home-link" href="#features">Features</a>
      <button class="btn-login-nav" onclick="goToLogin()">Login</button>
    </div>
  </div>

  <div class="hero">
    <div class="hero-content">
      <span class="hero-icon">📚</span>
      <h1>BookVault</h1>
      <p>Your Digital Library Awaits</p>
      <p style="font-size: 1rem; margin-top: -1.5rem; margin-bottom: 2rem;">Discover, borrow, and explore thousands of books online</p>
      <button class="btn-get-started" onclick="goToLogin()">Get Started</button>
    </div>
  </div>

  <div class="features" id="features">
    <div class="features-container">
      <div class="features-title">Why Choose BookVault?</div>
      <div class="features-grid">
        <div class="feature-card">
          <span class="feature-icon">🔍</span>
          <div class="feature-title">Browse Catalog</div>
          <div class="feature-desc">Search and explore our extensive collection of books across all genres and categories.</div>
        </div>
        <div class="feature-card">
          <span class="feature-icon">📖</span>
          <div class="feature-title">Easy Borrowing</div>
          <div class="feature-desc">Borrow books with just a few clicks and manage your library account effortlessly.</div>
        </div>
        <div class="feature-card">
          <span class="feature-icon">⏰</span>
          <div class="feature-title">Due Reminders</div>
          <div class="feature-desc">Stay on top of your borrowed books with automatic renewal and due date notifications.</div>
        </div>
      </div>
    </div>
  </div>

  <div class="footer">
    <p>&copy; 2024 BookVault Online Library System. All rights reserved.</p>
  </div>
</div>

<!-- LOGIN PAGE -->
<div id="login-page" class="page">
  <div class="login-wrap">
    <div class="login-brand">
      <span class="brand-icon">📚</span>
      <h1>BookVault</h1>
      <p>Online Library System</p>
    </div>
    <div id="error-alert" class="alert alert-error" style="display: none;"></div>
    <form class="login-form" id="login-form" onsubmit="handleLogin(event)">
      <div class="field">
        <label for="username">Username</label>
        <input type="text" id="username" name="username" placeholder="Enter username" autocomplete="username">
      </div>
      <div class="field">
        <label for="password">Password</label>
        <input type="password" id="password" name="password" placeholder="Enter password" autocomplete="current-password">
      </div>
      <button type="submit" class="btn-login">Sign In</button>
    </form>
    <p class="hint">Demo: <code>admin</code> / <code>admin123</code> or <code>jdelacruz</code> / <code>library1</code></p>
    <div class="back-btn">
      <a onclick="goToHome()">← Back to Home</a>
    </div>
  </div>
</div>

<script>
const users = {
  'admin': { password: 'admin123', name: 'Admin User', role: 'Librarian' },
  'jdelacruz': { password: 'library1', name: 'Juan Dela Cruz', role: 'Student' }
};

function goToHome() {
  document.getElementById('login-page').classList.remove('active');
  document.getElementById('home-page').classList.add('active');
  document.getElementById('login-form').reset();
  document.getElementById('error-alert').style.display = 'none';
}

function goToLogin() {
  document.getElementById('home-page').classList.remove('active');
  document.getElementById('login-page').classList.add('active');
}

function handleLogin(event) {
  event.preventDefault();
  
  const username = document.getElementById('username').value.trim();
  const password = document.getElementById('password').value;
  const errorAlert = document.getElementById('error-alert');
  
  if (!username || !password) {
    showError('All fields are required.');
    return;
  }
  
  if (!users[username]) {
    showError('Invalid username or password.');
    return;
  }
  
  if (users[username].password !== password) {
    showError('Invalid username or password.');
    return;
  }
  
  // Login successful
  const user = { username, ...users[username] };
  localStorage.setItem('user', JSON.stringify(user));
  alert('✓ Login successful! Welcome, ' + user.name);
  goToHome();
}

function showError(message) {
  const errorAlert = document.getElementById('error-alert');
  errorAlert.textContent = '⚠ ' + message;
  errorAlert.style.display = 'block';
}
</script>

</body>
</html>