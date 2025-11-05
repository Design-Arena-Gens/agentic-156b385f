<?php
// Placeholder for potential PHP logic or server-side configuration
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>TechForge Labs</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&display=swap"
      rel="stylesheet"
    />
    <style>
      :root {
        color-scheme: light dark;
        --bg-primary: #060b28;
        --bg-secondary: rgba(10, 16, 42, 0.65);
        --bg-card: rgba(13, 19, 46, 0.65);
        --bg-card-light: rgba(255, 255, 255, 0.06);
        --accent: #7f5af0;
        --accent-gradient: linear-gradient(120deg, #7f5af0, #2cb1ff, #9ef0ff);
        --text-primary: #f8f9ff;
        --text-secondary: rgba(248, 249, 255, 0.7);
        --glass-border: 1px solid rgba(255, 255, 255, 0.12);
        --shadow: 0 20px 40px -25px rgba(0, 0, 0, 0.45);
        --shadow-hover: 0 32px 65px -25px rgba(127, 90, 240, 0.55);
      }

      * {
        box-sizing: border-box;
      }

      html,
      body {
        margin: 0;
        padding: 0;
        background: radial-gradient(circle at top right, rgba(17, 24, 59, 0.9), #030712);
        color: var(--text-primary);
        font-family: "Inter", system-ui, -apple-system, "Segoe UI", sans-serif;
        scroll-behavior: smooth;
        min-height: 100%;
      }

      body::before {
        content: "";
        position: fixed;
        inset: 0;
        background: radial-gradient(circle at 18% 10%, rgba(127, 90, 240, 0.18), transparent 35%),
          radial-gradient(circle at 82% 8%, rgba(44, 177, 255, 0.24), transparent 40%),
          radial-gradient(circle at 50% 90%, rgba(158, 240, 255, 0.15), transparent 55%);
        filter: blur(95px);
        z-index: -2;
      }

      body::after {
        content: "";
        position: fixed;
        inset: 0;
        background: url("data:image/svg+xml,%3Csvg width='167' height='167' viewBox='0 0 167 167' fill='none' xmlns='http://www.w3.org/2000/svg'%3E%3Crect x='0.5' y='0.5' width='166' height='166' rx='8.5' stroke='rgba(255,255,255,0.05)' stroke-dasharray='8 18'/%3E%3C/svg%3E");
        opacity: 0.25;
        z-index: -1;
      }

      main {
        max-width: 1200px;
        margin: 0 auto;
        padding: 96px 24px 120px;
        display: flex;
        flex-direction: column;
        gap: 96px;
      }

      .glass {
        background: var(--bg-card);
        border: var(--glass-border);
        border-radius: 24px;
        box-shadow: var(--shadow);
        backdrop-filter: blur(20px) saturate(180%);
      }

      header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        padding: 18px 26px;
        border: var(--glass-border);
        border-radius: 999px;
        background: rgba(10, 16, 42, 0.85);
        position: sticky;
        top: 24px;
        z-index: 10;
        backdrop-filter: blur(20px) saturate(180%);
        box-shadow: 0 10px 45px -30px rgba(127, 90, 240, 0.35);
      }

      header .brand {
        display: flex;
        align-items: center;
        gap: 14px;
      }

      header .brand-symbol {
        width: 42px;
        height: 42px;
        border-radius: 14px;
        background: var(--accent-gradient);
        display: grid;
        place-items: center;
        font-weight: 700;
        font-size: 20px;
        color: #030712;
      }

      header nav {
        display: flex;
        gap: 22px;
        font-size: 15px;
      }

      header nav a {
        color: var(--text-secondary);
        text-decoration: none;
        position: relative;
        transition: color 180ms ease, transform 180ms ease;
      }

      header nav a::after {
        content: "";
        position: absolute;
        left: 0;
        bottom: -6px;
        width: 100%;
        height: 2px;
        background: var(--accent-gradient);
        transform: scaleX(0);
        transform-origin: left;
        transition: transform 180ms ease;
      }

      header nav a:hover,
      header nav a:focus-visible {
        color: var(--text-primary);
        transform: translateY(-2px);
      }

      header nav a:hover::after,
      header nav a:focus-visible::after {
        transform: scaleX(1);
      }

      .cta-button {
        padding: 12px 22px;
        border-radius: 999px;
        border: none;
        color: #050816;
        font-weight: 600;
        background: var(--accent-gradient);
        cursor: pointer;
        box-shadow: 0 12px 30px -16px rgba(44, 177, 255, 0.85);
        transition: transform 200ms ease, box-shadow 200ms ease;
      }

      .cta-button:hover,
      .cta-button:focus-visible {
        transform: translateY(-2px);
        box-shadow: var(--shadow-hover);
      }

      .hero {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
        gap: 40px;
        align-items: center;
      }

      .hero-copy {
        display: flex;
        flex-direction: column;
        gap: 24px;
      }

      .hero-badge {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        padding: 8px 16px;
        border-radius: 999px;
        background: rgba(127, 90, 240, 0.12);
        color: var(--accent);
        font-size: 13px;
        font-weight: 600;
        border: 1px solid rgba(127, 90, 240, 0.45);
      }

      h1 {
        font-size: clamp(2.8rem, 4vw, 4.2rem);
        font-weight: 800;
        letter-spacing: -0.04em;
        line-height: 1.08;
        margin: 0;
      }

      h1 span {
        background: var(--accent-gradient);
        -webkit-background-clip: text;
        color: transparent;
      }

      p.lead {
        font-size: 1.05rem;
        line-height: 1.75;
        color: var(--text-secondary);
        margin: 0;
      }

      .hero-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 18px;
        align-items: center;
      }

      .hero-actions .link {
        color: var(--text-secondary);
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        font-weight: 500;
      }

      .hero-visual {
        position: relative;
        aspect-ratio: 4 / 3;
      }

      .hero-visual .orbital {
        position: absolute;
        inset: 0;
        border-radius: 32px;
        padding: 24px;
        background: radial-gradient(circle at top, rgba(127, 90, 240, 0.28), rgba(22, 31, 64, 0.95));
        overflow: hidden;
        border: 1px solid rgba(127, 90, 240, 0.25);
      }

      .hero-visual canvas {
        width: 100%;
        height: 100%;
        mix-blend-mode: screen;
      }

      .metrics {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
        gap: 24px;
      }

      .metric-card {
        padding: 32px 26px;
        border-radius: 22px;
        background: var(--bg-card-light);
        border: var(--glass-border);
        box-shadow: 0 18px 40px -28px rgba(0, 0, 0, 0.45);
        position: relative;
        overflow: hidden;
        transition: transform 220ms ease, border-color 220ms ease;
      }

      .metric-card:hover,
      .metric-card:focus-within {
        transform: translateY(-4px);
        border-color: rgba(127, 90, 240, 0.55);
      }

      .metric-card h2 {
        font-size: 2.4rem;
        margin: 0 0 4px;
      }

      .metric-card span {
        font-size: 0.9rem;
        color: var(--text-secondary);
      }

      .metric-card::after {
        content: "";
        position: absolute;
        top: -40%;
        right: -40%;
        width: 250px;
        height: 250px;
        background: radial-gradient(circle, rgba(127, 90, 240, 0.38), transparent 68%);
        opacity: 0;
        transition: opacity 250ms ease;
      }

      .metric-card:hover::after,
      .metric-card:focus-within::after {
        opacity: 1;
      }

      .grid {
        display: grid;
        gap: 24px;
      }

      .grid.two {
        grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
      }

      .grid.three {
        grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
      }

      section {
        display: flex;
        flex-direction: column;
        gap: 28px;
      }

      .section-title {
        display: flex;
        align-items: baseline;
        justify-content: space-between;
      }

      .section-title h3 {
        font-size: 1.9rem;
        margin: 0;
      }

      .section-title p {
        margin: 0;
        color: var(--text-secondary);
        max-width: 520px;
      }

      .card {
        padding: 28px;
        border-radius: 22px;
        background: var(--bg-card-light);
        border: var(--glass-border);
        display: flex;
        flex-direction: column;
        gap: 18px;
        box-shadow: 0 18px 36px -30px rgba(15, 23, 42, 0.4);
        transition: transform 220ms ease, border-color 220ms ease;
      }

      .card:hover,
      .card:focus-within {
        transform: translateY(-3px);
        border-color: rgba(44, 177, 255, 0.4);
      }

      .card-icon {
        width: 48px;
        height: 48px;
        border-radius: 16px;
        background: rgba(127, 90, 240, 0.2);
        display: grid;
        place-items: center;
        font-size: 1.4rem;
      }

      .highlight-block {
        padding: 34px;
        border-radius: 26px;
        background: linear-gradient(135deg, rgba(127, 90, 240, 0.18), rgba(27, 37, 74, 0.9));
        border: 1px solid rgba(127, 90, 240, 0.28);
        display: grid;
        gap: 24px;
      }

      .highlight-block pre {
        margin: 0;
        background: rgba(6, 12, 30, 0.75);
        border: 1px solid rgba(127, 90, 240, 0.35);
        color: var(--text-secondary);
        border-radius: 18px;
        padding: 20px;
        overflow-x: auto;
        font-size: 0.95rem;
        line-height: 1.7;
      }

      .timeline {
        display: grid;
        gap: 22px;
      }

      .timeline-item {
        position: relative;
        padding-left: 24px;
      }

      .timeline-item::before {
        content: "";
        position: absolute;
        left: 5px;
        top: 8px;
        bottom: -18px;
        width: 2px;
        background: rgba(127, 90, 240, 0.4);
      }

      .timeline-item:last-child::before {
        bottom: 8px;
      }

      .timeline-item::after {
        content: "";
        position: absolute;
        left: 0;
        top: 8px;
        width: 12px;
        height: 12px;
        border-radius: 50%;
        background: var(--accent-gradient);
      }

      .timeline-item h4 {
        margin: 0 0 6px;
        font-size: 1.1rem;
      }

      .timeline-item span {
        color: var(--text-secondary);
        font-size: 0.92rem;
      }

      footer {
        padding: 36px 0 24px;
        text-align: center;
        color: var(--text-secondary);
        font-size: 0.92rem;
        border-top: 1px solid rgba(127, 90, 240, 0.18);
      }

      footer span {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 18px;
        border-radius: 999px;
        background: rgba(127, 90, 240, 0.12);
        border: 1px solid rgba(127, 90, 240, 0.35);
      }

      @media (max-width: 768px) {
        header {
          flex-direction: column;
          align-items: stretch;
          gap: 12px;
        }

        header nav {
          justify-content: space-between;
        }

        .hero-actions {
          flex-direction: column;
          align-items: stretch;
        }
      }
    </style>
  </head>
  <body>
    <header>
      <div class="brand">
        <div class="brand-symbol">TF</div>
        <div>
          <div style="font-size: 1rem; font-weight: 600;">TechForge Labs</div>
          <div style="font-size: 0.78rem; color: var(--text-secondary);">
            Engineering tomorrow's experiences
          </div>
        </div>
      </div>
      <nav>
        <a href="#platform">Platform</a>
        <a href="#capabilities">Capabilities</a>
        <a href="#stack">Stack</a>
        <a href="#roadmap">Roadmap</a>
      </nav>
      <button class="cta-button" type="button">Launch Console</button>
    </header>

    <main>
      <section class="hero">
        <div class="hero-copy">
          <span class="hero-badge">Latest release · Aurora v2.3</span>
          <h1>
            Orchestrate the next generation of <span>intelligent products</span> with precision.
          </h1>
          <p class="lead">
            TechForge Labs provides modular infrastructure, observability, and adaptive tooling so
            your teams can ship resilient, AI-native platforms without the operational drag.
          </p>
          <div class="hero-actions">
            <button class="cta-button" type="button">Start Building</button>
            <a class="link" href="#stack">
              Explore the architecture
              <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.6">
                <path d="M4 9h10m0 0-4-4m4 4-4 4" stroke-linecap="round" stroke-linejoin="round" />
              </svg>
            </a>
          </div>
          <div class="metrics">
            <div class="metric-card glass">
              <h2>2.8B</h2>
              <span>requests served monthly with zero downtime</span>
            </div>
            <div class="metric-card glass">
              <h2>42%</h2>
              <span>increase in developer velocity YoY</span>
            </div>
            <div class="metric-card glass">
              <h2>15 ms</h2>
              <span>median response time across 160+ edge regions</span>
            </div>
          </div>
        </div>
        <aside class="hero-visual glass" aria-hidden="true">
          <div class="orbital">
            <canvas id="galaxy"></canvas>
          </div>
        </aside>
      </section>

      <section id="platform">
        <div class="section-title">
          <h3>Platform Building Blocks</h3>
          <p>
            Modular services that connect data, inference, and real-time collaboration through a
            unified control plane that easily slots into your existing stack.
          </p>
        </div>
        <div class="grid three">
          <article class="card glass">
            <div class="card-icon">⚡</div>
            <h4>Realtime Mesh</h4>
            <p>
              Synchronize high-frequency state across regions with deterministic conflict resolution
              and edge-aware scaling.
            </p>
          </article>
          <article class="card glass">
            <div class="card-icon">🧠</div>
            <h4>Inference Spine</h4>
            <p>
              Bridge hosted and bring-your-own models with unified tracing, experimentation, and
              automated rollback capabilities.
            </p>
          </article>
          <article class="card glass">
            <div class="card-icon">🔐</div>
            <h4>Identity Shield</h4>
            <p>
              Zero-trust authentication with adaptive policies, device intelligence, and fine-grained
              governance baked in.
            </p>
          </article>
        </div>
      </section>

      <section id="capabilities">
        <div class="section-title">
          <h3>Operational Superpowers</h3>
          <p>
            Ship faster with a platform engineered for modern product teams—autonomous workflows,
            automated compliance, and deep observability running in the background.
          </p>
        </div>
        <div class="grid two">
          <article class="highlight-block glass">
            <h4>Experience-first pipelines</h4>
            <p>
              Our release pipelines simulate user journeys, monitor live signals, and automatically
              calibrate safeguards before deployments hit production.
            </p>
            <pre><code>$ forge deploy --env=production --canary 12%
[13:02:44] running release playbooks...
[13:02:49] synthetic monitors nominal
[13:03:03] guardrails calibrated (42 signals tracked)
[13:03:11] deploy complete — latency shift +1.2 ms</code></pre>
          </article>
          <article class="card glass">
            <h4>Signals you can feel</h4>
            <p>
              Unified telemetry streams with AI-assisted correlations mean you spot anomalies before
              customers notice them.
            </p>
            <ul style="margin: 0; padding-left: 18px; color: var(--text-secondary); line-height: 1.7;">
              <li>Full-fidelity tracing down to the last inference call</li>
              <li>Golden metrics out of the box with adaptive baselines</li>
              <li>AI-curated incident playbooks tailored to your stack</li>
            </ul>
          </article>
        </div>
      </section>

      <section id="stack">
        <div class="section-title">
          <h3>Reference Architecture</h3>
          <p>
            Assemble a resilient product platform from pre-tuned components, or integrate TechForge
            modules à la carte. Every layer is observable, extensible, and API-first.
          </p>
        </div>
        <div class="grid three">
          <article class="card glass">
            <div class="card-icon">🌐</div>
            <h4>Edge Experience Layer</h4>
            <p>
              Performant delivery at global scale with automatic personalization policies executed at
              the edge.
            </p>
          </article>
          <article class="card glass">
            <div class="card-icon">🪐</div>
            <h4>Workflow Fabric</h4>
            <p>
              Multi-tenant orchestration with DAG-level observability and secure cross-service
              coordination.
            </p>
          </article>
          <article class="card glass">
            <div class="card-icon">🧩</div>
            <h4>Composable Data Plane</h4>
            <p>
              Blend analytical and operational workloads with smart caching, row-level security, and
              AI-powered query hints.
            </p>
          </article>
        </div>
      </section>

      <section id="roadmap">
        <div class="section-title">
          <h3>Flightpath Roadmap</h3>
          <p>
            A transparent look at how we evolve the platform and partner with early adopters to push
            the edge of what’s possible.
          </p>
        </div>
        <div class="timeline glass">
          <div class="timeline-item">
            <h4>Q2 · Adaptive Guardrails</h4>
            <span>Fine-tuned controls that auto-remediate anomalies in milliseconds.</span>
          </div>
          <div class="timeline-item">
            <h4>Q3 · Realtime Agent Mesh</h4>
            <span>Collaborative AI agents that operate across your org with live context.</span>
          </div>
          <div class="timeline-item">
            <h4>Q4 · Developer Copilot SDK</h4>
            <span>Embedded coding and observability copilots baked into your IDE and CLI.</span>
          </div>
        </div>
      </section>
    </main>

    <footer>
      <span>
        Crafted at warp speed ·
        <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="1.5">
          <path d="m2 8 3.5 3.5L12 5" stroke-linecap="round" stroke-linejoin="round" />
        </svg>
        Join the private beta
      </span>
    </footer>

    <script>
      const canvas = document.getElementById("galaxy");
      const ctx = canvas.getContext("2d");
      const resizeCanvas = () => {
        const { width, height } = canvas.getBoundingClientRect();
        const scale = window.devicePixelRatio || 1;
        canvas.width = width * scale;
        canvas.height = height * scale;
        ctx.scale(scale, scale);
      };

      let particles = [];
      const particleCount = 48;
      const createParticles = () => {
        particles = Array.from({ length: particleCount }, (_, i) => ({
          angle: Math.random() * Math.PI * 2,
          radius: 30 + Math.random() * 120,
          size: 1 + Math.random() * 3,
          speed: 0.0015 + Math.random() * 0.0025,
          hue: 250 + Math.random() * 60,
          phase: i / particleCount,
        }));
      };

      const render = () => {
        const { width, height } = canvas.getBoundingClientRect();
        ctx.clearRect(0, 0, width, height);
        const centerX = width / 2;
        const centerY = height / 2;

        particles.forEach((p) => {
          p.angle += p.speed;
          const x = centerX + Math.cos(p.angle) * p.radius;
          const y = centerY + Math.sin(p.angle * 1.12) * p.radius * 0.6;
          ctx.beginPath();
          const gradient = ctx.createRadialGradient(x, y, 0, x, y, p.size * 12);
          gradient.addColorStop(0, `hsla(${p.hue}, 95%, 68%, 0.8)`);
          gradient.addColorStop(1, "hsla(248, 82%, 12%, 0)");
          ctx.fillStyle = gradient;
          ctx.arc(x, y, p.size * 4, 0, Math.PI * 2);
          ctx.fill();
        });

        requestAnimationFrame(render);
      };

      const init = () => {
        resizeCanvas();
        createParticles();
        render();
      };

      window.addEventListener("resize", () => {
        resizeCanvas();
        createParticles();
      });

      init();

      const observer = new IntersectionObserver(
        (entries) => {
          entries.forEach((entry) => {
            if (entry.isIntersecting) {
              entry.target.classList.add("visible");
            }
          });
        },
        { threshold: 0.35 }
      );

      document.querySelectorAll(".card, .metric-card, .highlight-block, .timeline-item").forEach((el) => {
        el.classList.add("reveal");
        observer.observe(el);
      });
    </script>
  </body>
</html>
