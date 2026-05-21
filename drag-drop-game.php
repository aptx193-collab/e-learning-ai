<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Game untuk Belajar Pemrograman</title>
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body {
      background: linear-gradient(135deg, #0f2027, #203a43, #2c5364);
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      min-height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      padding: 20px;
    }
    .container {
      max-width: 900px;
      width: 100%;
      background: rgba(255, 255, 255, 0.08);
      backdrop-filter: blur(20px);
      -webkit-backdrop-filter: blur(20px);
      border-radius: 30px;
      padding: 40px;
      box-shadow: 0 30px 50px rgba(0, 0, 0, 0.4);
      border: 1px solid rgba(255, 255, 255, 0.15);
      color: #fff;
    }
    h1 {
      text-align: center;
      font-size: 2.8rem;
      margin-bottom: 10px;
      background: linear-gradient(to right, #f9d423, #ff4e50);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
    }
    .subtitle {
      text-align: center;
      color: #ccc;
      margin-bottom: 30px;
      font-size: 1.1rem;
    }
    .game-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
      gap: 25px;
    }
    .card {
      background: rgba(255, 255, 255, 0.12);
      border-radius: 20px;
      padding: 25px 20px;
      text-align: center;
      transition: all 0.3s ease;
      backdrop-filter: blur(10px);
      border: 1px solid rgba(255, 255, 255, 0.2);
      display: flex;
      flex-direction: column;
      justify-content: space-between;
    }
    .card:hover {
      transform: translateY(-8px);
      background: rgba(255, 255, 255, 0.2);
      box-shadow: 0 20px 35px rgba(0, 0, 0, 0.6);
      border-color: rgba(255, 255, 255, 0.5);
    }
    .icon {
      font-size: 3.5rem;
      margin-bottom: 15px;
    }
    .card h3 {
      font-size: 1.4rem;
      margin-bottom: 10px;
      color: #ffd700;
    }
    .card p {
      font-size: 0.95rem;
      color: #ddd;
      margin-bottom: 20px;
      flex: 1;
    }
    .btn {
      display: inline-block;
      padding: 12px 20px;
      background: linear-gradient(135deg, #f9d423, #ff4e50);
      color: #000;
      font-weight: bold;
      border-radius: 30px;
      text-decoration: none;
      transition: 0.3s;
      border: none;
      cursor: pointer;
      font-size: 0.95rem;
    }
    .btn:hover {
      opacity: 0.9;
      transform: scale(1.05);
      box-shadow: 0 10px 20px rgba(0,0,0,0.4);
    }
    footer {
      text-align: center;
      margin-top: 30px;
      color: #aaa;
      font-size: 0.9rem;
    }
  </style>
</head>
<body>
  <div class="container">
    <h1>🚀 Game untuk Belajar Pemrograman</h1>
    <p class="subtitle">Pilih dan mainkan langsung di browser – asah logika sambil bersenang-senang!</p>

    <div class="game-grid">
      <!-- Card 1 -->
      <div class="card">
        <div class="icon">🐸</div>
        <h3>Flexbox Froggy</h3>
        <p>Latih CSS Flexbox dengan membantu katak mencapai lily pad.</p>
        <a href="https://flexboxfroggy.com" target="_blank" class="btn">Mainkan 🎮</a>
      </div>

      <!-- Card 2 -->
      <div class="card">
        <div class="icon">🌱</div>
        <h3>Grid Garden</h3>
        <p>Kuasai CSS Grid sambil menanam wortel di kebun virtual.</p>
        <a href="https://cssgridgarden.com" target="_blank" class="btn">Mainkan 🎮</a>
      </div>

      <!-- Card 3 -->
      <div class="card">
        <div class="icon">🍽️</div>
        <h3>CSS Diner</h3>
        <p>Belajar CSS selector lewat menu restoran yang unik.</p>
        <a href="https://flukeout.github.io" target="_blank" class="btn">Mainkan 🎮</a>
      </div>

      <!-- Card 4 -->
      <div class="card">
        <div class="icon">⚔️</div>
        <h3>CodeCombat</h3>
        <p>Game RPG seru untuk belajar Python & JavaScript.</p>
        <a href="https://codecombat.com" target="_blank" class="btn">Mainkan 🎮</a>
      </div>

      <!-- Card 5 -->
      <div class="card">
        <div class="icon">🧩</div>
        <h3>CheckiO</h3>
        <p>Pecahkan tantangan coding Python/JS di dunia fantasi.</p>
        <a href="https://checkio.org" target="_blank" class="btn">Mainkan 🎮</a>
      </div>

      <!-- Card 6 -->
      <div class="card">
        <div class="icon">🏢</div>
        <h3>Elevator Saga</h3>
        <p>Program lift dengan JavaScript agar penumpang sampai tujuan.</p>
        <a href="https://play.elevatorsaga.com" target="_blank" class="btn">Mainkan 🎮</a>
      </div>

      <!-- Card 7 -->
      <div class="card">
        <div class="icon">🤖</div>
        <h3>Screeps</h3>
        <p>MMO sandbox tempat kamu memprogram koloni AI sendiri.</p>
        <a href="https://screeps.com" target="_blank" class="btn">Mainkan 🎮</a>
      </div>

      <!-- Card 8 -->
      <div class="card">
        <div class="icon">🐒</div>
        <h3>CodeMonkey</h3>
        <p>Belajar coding dengan membantu monyet mendapatkan pisang.</p>
        <a href="https://www.codemonkey.com" target="_blank" class="btn">Mainkan 🎮</a>
      </div>
    </div>

    <footer>
      ✨ Klik kartu untuk membuka game di tab baru. Selamat belajar dan bermain!
    </footer>
  </div>
</body>
</html>