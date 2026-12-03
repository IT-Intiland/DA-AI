<style>
  :root {
    --nf-bg-1: #0b1220;
    --nf-bg-2: #12243f;
    --nf-accent-1: #ff7a18;
    --nf-accent-2: #00c6ff;
    --nf-accent-3: #6ee7b7;
    --nf-text: #eaf2ff;
    --nf-muted: #b3c3df;
  }

  .nf-wrap {
    min-height: calc(100vh - 120px);
    position: relative;
    overflow: hidden;
    border-radius: 16px;
    background:
      radial-gradient(circle at 15% 20%, rgba(255,122,24,0.25), transparent 35%),
      radial-gradient(circle at 85% 15%, rgba(0,198,255,0.2), transparent 30%),
      radial-gradient(circle at 70% 80%, rgba(110,231,183,0.16), transparent 35%),
      linear-gradient(135deg, var(--nf-bg-1), var(--nf-bg-2));
    box-shadow: 0 18px 40px rgba(0, 0, 0, 0.35);
  }

  .nf-grid {
    position: absolute;
    inset: 0;
    opacity: 0.18;
    background-image:
      linear-gradient(rgba(255,255,255,0.08) 1px, transparent 1px),
      linear-gradient(90deg, rgba(255,255,255,0.08) 1px, transparent 1px);
    background-size: 30px 30px;
    mask-image: radial-gradient(circle at center, black 35%, transparent 90%);
    animation: nfGridMove 14s linear infinite;
  }

  .nf-particles span {
    position: absolute;
    display: block;
    border-radius: 999px;
    filter: blur(0.2px);
    animation: floatUp linear infinite;
    opacity: 0.55;
  }

  .nf-particles span:nth-child(1)  { left: 8%;  width: 8px;  height: 8px;  background: #ff7a18; animation-duration: 10s; animation-delay: -2s; }
  .nf-particles span:nth-child(2)  { left: 16%; width: 5px;  height: 5px;  background: #00c6ff; animation-duration: 13s; animation-delay: -6s; }
  .nf-particles span:nth-child(3)  { left: 24%; width: 7px;  height: 7px;  background: #6ee7b7; animation-duration: 11s; animation-delay: -3s; }
  .nf-particles span:nth-child(4)  { left: 33%; width: 4px;  height: 4px;  background: #ff7a18; animation-duration: 12s; animation-delay: -7s; }
  .nf-particles span:nth-child(5)  { left: 41%; width: 9px;  height: 9px;  background: #00c6ff; animation-duration: 15s; animation-delay: -9s; }
  .nf-particles span:nth-child(6)  { left: 49%; width: 6px;  height: 6px;  background: #6ee7b7; animation-duration: 10s; animation-delay: -4s; }
  .nf-particles span:nth-child(7)  { left: 57%; width: 5px;  height: 5px;  background: #ff7a18; animation-duration: 14s; animation-delay: -8s; }
  .nf-particles span:nth-child(8)  { left: 66%; width: 7px;  height: 7px;  background: #00c6ff; animation-duration: 12s; animation-delay: -5s; }
  .nf-particles span:nth-child(9)  { left: 74%; width: 6px;  height: 6px;  background: #6ee7b7; animation-duration: 13s; animation-delay: -1s; }
  .nf-particles span:nth-child(10) { left: 82%; width: 4px;  height: 4px;  background: #ff7a18; animation-duration: 11s; animation-delay: -10s; }
  .nf-particles span:nth-child(11) { left: 90%; width: 9px;  height: 9px;  background: #00c6ff; animation-duration: 15s; animation-delay: -2s; }
  .nf-particles span:nth-child(12) { left: 96%; width: 5px;  height: 5px;  background: #6ee7b7; animation-duration: 10s; animation-delay: -6s; }

  .nf-inner {
    position: relative;
    z-index: 2;
    min-height: calc(100vh - 120px);
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 32px 18px;
  }

  .nf-card {
    width: min(780px, 96%);
    border: 1px solid rgba(255,255,255,0.18);
    background: rgba(10, 19, 34, 0.65);
    backdrop-filter: blur(8px);
    border-radius: 20px;
    text-align: center;
    color: var(--nf-text);
    padding: 34px 20px;
    animation: nfEnter 700ms ease-out;
  }

  .nf-badge404 {
    font-size: clamp(60px, 16vw, 160px);
    line-height: 0.9;
    letter-spacing: 2px;
    font-weight: 800;
    margin-bottom: 8px;
    background: linear-gradient(90deg, var(--nf-accent-1), var(--nf-accent-2), var(--nf-accent-3));
    -webkit-background-clip: text;
    background-clip: text;
    color: transparent;
    text-shadow: 0 10px 30px rgba(0,0,0,0.35);
    animation: nfGlow 2.6s ease-in-out infinite;
  }

  .nf-title {
    font-size: clamp(20px, 4vw, 36px);
    font-weight: 700;
    margin: 0;
  }

  .nf-desc {
    margin: 12px auto 22px auto;
    color: var(--nf-muted);
    max-width: 620px;
    font-size: 15px;
  }

  .nf-actions {
    display: flex;
    gap: 10px;
    justify-content: center;
    flex-wrap: wrap;
  }

  .nf-btn {
    border: 0;
    border-radius: 999px;
    padding: 10px 20px;
    font-weight: 700;
    text-decoration: none;
    transition: transform 0.2s ease, box-shadow 0.2s ease, filter 0.2s ease;
  }

  .nf-btn-home {
    color: #04111f;
    background: linear-gradient(135deg, #ffe08a, #ffb347);
    box-shadow: 0 8px 20px rgba(255, 180, 71, 0.35);
  }

  .nf-btn-back {
    color: #eaf2ff;
    background: rgba(255,255,255,0.08);
    border: 1px solid rgba(255,255,255,0.2);
  }

  .nf-btn:hover {
    transform: translateY(-2px);
    filter: brightness(1.04);
  }

  .nf-ring {
    margin: 18px auto 0 auto;
    width: 74px;
    height: 74px;
    border-radius: 999px;
    position: relative;
  }

  .nf-ring::before,
  .nf-ring::after {
    content: "";
    position: absolute;
    inset: 0;
    border-radius: 999px;
    border: 2px solid rgba(255,255,255,0.2);
    animation: nfPulse 2s ease-out infinite;
  }

  .nf-ring::after {
    animation-delay: 1s;
  }

  .nf-ring i {
    position: absolute;
    inset: 0;
    display: grid;
    place-items: center;
    color: #ffd77a;
    font-size: 28px;
  }

  @keyframes floatUp {
    0%   { transform: translateY(110vh) scale(0.8); opacity: 0; }
    20%  { opacity: 0.65; }
    100% { transform: translateY(-20vh) scale(1.2); opacity: 0; }
  }

  @keyframes nfGlow {
    0%, 100% { filter: drop-shadow(0 0 0 rgba(255,255,255,0.0)); }
    50%      { filter: drop-shadow(0 0 18px rgba(255,255,255,0.24)); }
  }

  @keyframes nfPulse {
    0%   { transform: scale(0.7); opacity: 0.7; }
    100% { transform: scale(1.35); opacity: 0; }
  }

  @keyframes nfEnter {
    from { transform: translateY(20px); opacity: 0; }
    to   { transform: translateY(0); opacity: 1; }
  }

  @keyframes nfGridMove {
    from { transform: translateY(0); }
    to   { transform: translateY(30px); }
  }

  @media (max-width: 576px) {
    .nf-card { padding: 26px 14px; }
    .nf-desc { font-size: 14px; }
  }
</style>

<section class="content">
  <div class="container-fluid">
    <div class="nf-wrap">
      <div class="nf-grid"></div>

      <div class="nf-particles" aria-hidden="true">
        <span></span><span></span><span></span><span></span><span></span><span></span>
        <span></span><span></span><span></span><span></span><span></span><span></span>
      </div>

      <div class="nf-inner">
        <div class="nf-card">
          <div class="nf-badge404">404</div>
          <h1 class="nf-title">Oops, URL Not Found</h1>
          <p class="nf-desc">
            <!-- Halaman yang anda cari tidak tersedia. -->
          </p>

          <div class="nf-actions">
            <a href="index.php" class="nf-btn nf-btn-home">Back to Dashboard</a>
            <!-- <a href="javascript:history.back()" class="nf-btn nf-btn-back">Go Back</a> -->
          </div>

          <!-- <div class="nf-ring" aria-hidden="true">
            <i class="fas fa-link"></i>
          </div> -->
        </div>
      </div>
    </div>
  </div>
</section>