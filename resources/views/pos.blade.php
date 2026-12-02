<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ruang — Point of Sale</title>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --paper: #f5f4ef;
            --white: #fffefa;
            --ink: #222d27;
            --muted: #858b83;
            --line: #e5e5dc;
            --green: #244b3d;
            --green-light: #e4ece5;
            --clay: #bc765a;
        }

        * { box-sizing: border-box; }
        body {
            margin: 0;
            background: var(--paper);
            color: var(--ink);
            font-family: 'DM Sans', sans-serif;
        }
        a { color: inherit; text-decoration: none; }
        button { font: inherit; cursor: pointer; }
        .page { max-width: 1440px; margin: auto; padding: 0 6.2%; }

        .topbar {
            height: 76px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid var(--line);
        }
        .brand {
            display: flex;
            align-items: center;
            gap: 10px;
            font: 800 20px 'Manrope', sans-serif;
            letter-spacing: -1px;
        }
        .brand-mark {
            width: 27px;
            height: 27px;
            border: 1.5px solid var(--green);
            border-radius: 50%;
            position: relative;
        }
        .brand-mark:after {
            content: '';
            position: absolute;
            width: 9px;
            height: 9px;
            background: var(--green);
            border-radius: 50%;
            top: 7px;
            left: 7px;
        }
        .nav { display: flex; gap: 30px; align-items: center; }
        .nav a { font-size: 12px; color: #777e76; }
        .nav a.active { color: var(--ink); font-weight: 700; }
        .top-actions { display: flex; align-items: center; gap: 16px; }
        .store-label { font-size: 11px; color: var(--muted); }
        .avatar {
            width: 32px;
            height: 32px;
            display: grid;
            place-items: center;
            border-radius: 50%;
            background: #e8ded1;
            color: #76533f;
            font-size: 11px;
            font-weight: 700;
        }

        .intro {
            padding: 54px 0 32px;
            display: grid;
            grid-template-columns: 1.15fr .85fr;
            align-items: end;
            gap: 35px;
        }
        .kicker {
            color: var(--clay);
            font-size: 10px;
            letter-spacing: 2px;
            font-weight: 700;
            margin-bottom: 17px;
        }
        h1 {
            font: 800 clamp(34px, 4vw, 54px)/1.08 'Manrope', sans-serif;
            letter-spacing: -2.5px;
            max-width: 600px;
            margin: 0;
        }
        h1 span { color: var(--green); }
        .intro-note {
            max-width: 300px;
            margin: 0 0 4px auto;
            font-size: 13px;
            line-height: 1.8;
            color: var(--muted);
        }

        .hero {
            background: var(--green);
            color: #f8f7f0;
            border-radius: 4px;
            min-height: 300px;
            padding: 35px 4.5%;
            position: relative;
            overflow: hidden;
            display: grid;
            grid-template-columns: 1fr .8fr;
            align-items: center;
            gap: 30px;
        }
        .hero:before {
            content: '';
            position: absolute;
            width: 430px;
            height: 430px;
            border: 1px solid rgba(255,255,255,.12);
            border-radius: 50%;
            right: -100px;
            top: -150px;
        }
        .hero:after {
            content: '';
            position: absolute;
            width: 280px;
            height: 280px;
            border: 1px solid rgba(255,255,255,.1);
            border-radius: 50%;
            right: 0;
            top: -75px;
        }
        .hero-copy, .hero-figure { position: relative; z-index: 1; }
        .hero-label {
            color: #c6d3c8;
            font-size: 10px;
            letter-spacing: 1.8px;
            font-weight: 700;
        }
        .hero h2 {
            font: 700 16px 'Manrope', sans-serif;
            margin: 24px 0 8px;
            color: #dce5dc;
        }
        .revenue {
            font: 800 clamp(32px, 4vw, 48px) 'Manrope', sans-serif;
            letter-spacing: -2px;
            margin: 0;
        }
        .revenue-note {
            color: #c3d2c7;
            font-size: 11px;
            margin-top: 13px;
        }
        .revenue-note strong { color: #e4c98a; }
        .hero-figure {
            min-height: 210px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: flex-end;
        }
        .figure-label {
            font-size: 10px;
            letter-spacing: 1px;
            color: #c5d3c9;
            margin-bottom: 12px;
        }
        .bars {
            width: 100%;
            max-width: 340px;
            height: 145px;
            display: flex;
            align-items: end;
            gap: 9px;
            border-bottom: 1px solid rgba(255,255,255,.3);
            padding: 0 5px;
        }
        .bar {
            flex: 1;
            background: rgba(239, 231, 204, .65);
            min-width: 8px;
            border-radius: 2px 2px 0 0;
        }
        .bar:nth-child(2n) { background: rgba(255,255,255,.23); }
        .bar:nth-child(4) { background: #d9bd7a; }
        .bar:nth-child(7) { background: #d9bd7a; }
        .chart-labels {
            display: flex;
            justify-content: space-between;
            width: 100%;
            max-width: 340px;
            font-size: 9px;
            color: #b8c8bd;
            margin-top: 10px;
        }

        .metrics {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            background: var(--white);
            border: 1px solid var(--line);
            margin-top: 16px;
        }
        .metric { padding: 21px 25px; border-right: 1px solid var(--line); }
        .metric:last-child { border-right: 0; }
        .metric-label { color: var(--muted); font-size: 11px; }
        .metric-value {
            font: 700 24px 'Manrope', sans-serif;
            letter-spacing: -.8px;
            margin-top: 10px;
        }
        .metric-foot { color: var(--muted); font-size: 10px; margin-top: 6px; }
        .metric-foot strong { color: var(--green); }

        .lower {
            display: grid;
            grid-template-columns: 1.2fr .8fr;
            gap: 38px;
            padding: 42px 0 60px;
        }
        .section-heading {
            display: flex;
            justify-content: space-between;
            align-items: baseline;
            gap: 15px;
            padding-bottom: 15px;
            border-bottom: 1px solid var(--line);
        }
        .section-heading h3 {
            font: 700 16px 'Manrope', sans-serif;
            margin: 0;
            letter-spacing: -.4px;
        }
        .section-heading a { color: var(--green); font-size: 11px; font-weight: 700; }
        .transaction {
            display: grid;
            grid-template-columns: 1fr auto auto;
            gap: 25px;
            align-items: center;
            padding: 17px 0;
            border-bottom: 1px solid var(--line);
        }
        .transaction-id { font-size: 12px; font-weight: 700; }
        .transaction-time { color: var(--muted); font-size: 10px; margin-top: 5px; }
        .transaction-amount { font-size: 12px; font-weight: 700; }
        .transaction-state {
            color: var(--green);
            background: var(--green-light);
            border-radius: 2px;
            padding: 6px 9px;
            font-size: 9px;
            font-weight: 700;
        }
        .stock-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            padding: 17px 0;
            border-bottom: 1px solid var(--line);
        }
        .stock-name { font-size: 12px; font-weight: 600; }
        .stock-category { font-size: 10px; color: var(--muted); margin-top: 5px; }
        .stock-amount { font-size: 11px; color: var(--clay); font-weight: 700; }
        .stock-amount.ok { color: var(--green); }

        .footer {
            border-top: 1px solid var(--line);
            padding: 18px 0 25px;
            display: flex;
            justify-content: space-between;
            color: var(--muted);
            font-size: 10px;
        }

        @media (max-width: 850px) {
            .page { padding: 0 4%; }
            .nav { gap: 15px; }
            .intro { grid-template-columns: 1fr; padding-top: 40px; }
            .intro-note { margin: 0; }
            .hero { grid-template-columns: 1fr; }
            .hero-figure { align-items: flex-start; min-height: 130px; }
            .bars { height: 100px; }
            .lower { grid-template-columns: 1fr; gap: 32px; }
        }
        @media (max-width: 560px) {
            .topbar { height: 65px; }
            .nav { gap: 12px; }
            .nav a { font-size: 10px; }
            .nav a:nth-child(n+3) { display: none; }
            .store-label { display: none; }
            .intro { padding: 34px 0 25px; }
            h1 { letter-spacing: -1.5px; }
            .hero { padding: 28px 22px; }
            .metrics { grid-template-columns: 1fr; }
            .metric { border-right: 0; border-bottom: 1px solid var(--line); padding: 17px 20px; }
            .metric:last-child { border-bottom: 0; }
            .metric-value { font-size: 21px; }
            .lower { padding-top: 30px; }
            .transaction { gap: 12px; }
            .footer { gap: 10px; flex-wrap: wrap; }
        }
    </style>
</head>
<body>
<div class="page">
    <header class="topbar">
        <a href="#" class="brand">
            <span class="brand-mark"></span>
            <span>ruang.</span>
        </a>

        <nav class="nav">
            <a href="#" class="active">Ringkasan</a>
            <a href="#">Transaksi</a>
            <a href="#">Produk</a>
            <a href="#">Laporan</a>
        </nav>

        <div class="top-actions">
            <span class="store-label">Toko Kelontong</span>
            <span class="avatar">AD</span>
        </div>
    </header>

    <main>
        <section class="intro">
            <div>
                <div class="kicker">SISTEM PENJUALAN TOKO</div>
                <h1>Semua aktivitas toko,<br><span>dalam satu ruang.</span></h1>
            </div>
            <p class="intro-note">
                Pantau penjualan, transaksi, dan persediaan dengan ringkasan yang mudah dibaca.
            </p>
        </section>

        <section class="hero">
            <div class="hero-copy">
                <div class="hero-label">PENJUALAN HARI INI</div>
                <h2>Performa toko</h2>
                <p class="revenue">Rp 1.245.000</p>
                <div class="revenue-note"><strong>+12,8%</strong> dibandingkan hari sebelumnya</div>
            </div>

            <div class="hero-figure">
                <div class="figure-label">AKTIVITAS PENJUALAN</div>
                <div class="bars" aria-label="Grafik contoh aktivitas penjualan">
                    <span class="bar" style="height:28%"></span>
                    <span class="bar" style="height:44%"></span>
                    <span class="bar" style="height:36%"></span>
                    <span class="bar" style="height:68%"></span>
                    <span class="bar" style="height:52%"></span>
                    <span class="bar" style="height:77%"></span>
                    <span class="bar" style="height:92%"></span>
                    <span class="bar" style="height:65%"></span>
                    <span class="bar" style="height:81%"></span>
                    <span class="bar" style="height:58%"></span>
                    <span class="bar" style="height:72%"></span>
                    <span class="bar" style="height:100%"></span>
                </div>
                <div class="chart-labels">
                    <span>08.00</span><span>11.00</span><span>14.00</span><span>17.00</span>
                </div>
            </div>
        </section>

        <section class="metrics">
            <div class="metric">
                <div class="metric-label">Transaksi hari ini</div>
                <div class="metric-value">38</div>
                <div class="metric-foot">Transaksi tercatat</div>
            </div>
            <div class="metric">
                <div class="metric-label">Produk aktif</div>
                <div class="metric-value">126</div>
                <div class="metric-foot">Dalam katalog toko</div>
            </div>
            <div class="metric">
                <div class="metric-label">Stok perlu diperiksa</div>
                <div class="metric-value">04</div>
                <div class="metric-foot">Produk mendekati batas minimum</div>
            </div>
        </section>

        <section class="lower">
            <div>
                <div class="section-heading">
                    <h3>Transaksi terbaru</h3>
                    <a href="#">Lihat semua →</a>
                </div>

                <div class="transaction">
                    <div><div class="transaction-id">TRX-038</div><div class="transaction-time">Hari ini · 14:32</div></div>
                    <div class="transaction-amount">Rp 85.000</div>
                    <div class="transaction-state">Selesai</div>
                </div>
                <div class="transaction">
                    <div><div class="transaction-id">TRX-037</div><div class="transaction-time">Hari ini · 14:18</div></div>
                    <div class="transaction-amount">Rp 42.500</div>
                    <div class="transaction-state">Selesai</div>
                </div>
                <div class="transaction">
                    <div><div class="transaction-id">TRX-036</div><div class="transaction-time">Hari ini · 13:56</div></div>
                    <div class="transaction-amount">Rp 126.000</div>
                    <div class="transaction-state">Selesai</div>
                </div>
                <div class="transaction">
                    <div><div class="transaction-id">TRX-035</div><div class="transaction-time">Hari ini · 13:41</div></div>
                    <div class="transaction-amount">Rp 18.000</div>
                    <div class="transaction-state">Selesai</div>
                </div>
            </div>

            <div>
                <div class="section-heading">
                    <h3>Persediaan menipis</h3>
                    <a href="#">Kelola →</a>
                </div>

                <div class="stock-row">
                    <div><div class="stock-name">Mi instan</div><div class="stock-category">Makanan</div></div>
                    <div class="stock-amount">4 pcs</div>
                </div>
                <div class="stock-row">
                    <div><div class="stock-name">Susu UHT</div><div class="stock-category">Minuman</div></div>
                    <div class="stock-amount">6 pcs</div>
                </div>
                <div class="stock-row">
                    <div><div class="stock-name">Sabun mandi</div><div class="stock-category">Perawatan</div></div>
                    <div class="stock-amount">3 pcs</div>
                </div>
                <div class="stock-row">
                    <div><div class="stock-name">Biskuit</div><div class="stock-category">Makanan</div></div>
                    <div class="stock-amount ok">8 pcs</div>
                </div>
            </div>
        </section>
    </main>

    <footer class="footer">
        <span>ruang. — Point of Sale</span>
        <span>Dashboard toko</span>
    </footer>
</div>
</body>
</html>
