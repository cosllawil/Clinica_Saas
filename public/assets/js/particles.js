(() => {
  const canvas = document.querySelector("#particles-background");
  if (!canvas) return;
  const context = canvas.getContext("2d");
  let particles = [];
  const resize = () => {
    const ratio = Math.min(window.devicePixelRatio || 1, 2);
    canvas.width = window.innerWidth * ratio;
    canvas.height = window.innerHeight * ratio;
    context.setTransform(ratio, 0, 0, ratio, 0, 0);
    particles = Array.from({ length: 80 }, () => {
      const angle = Math.random() * Math.PI * 2;
      const speed = Math.random() * 0.38 * 0.65 + 0.38 * 0.35;
      return {
        x: Math.random() * innerWidth,
        y: Math.random() * innerHeight,
        vx: Math.cos(angle) * speed,
        vy: Math.sin(angle) * speed,
        r: Math.random() * 1.2 + 1.4,
      };
    });
  };
  const draw = () => {
    context.clearRect(0, 0, innerWidth, innerHeight);
    particles.forEach((p) => {
      p.x += p.vx;
      p.y += p.vy;
      if (p.x < 0 || p.x > innerWidth) p.vx *= -1;
      if (p.y < 0 || p.y > innerHeight) p.vy *= -1;
      context.beginPath();
      context.arc(p.x, p.y, p.r, 0, Math.PI * 2);
      context.fillStyle = "rgba(255,255,255,.9)";
      context.fill();
    });
    particles.forEach((a, i) =>
      particles.slice(i + 1).forEach((b) => {
        const d = Math.hypot(a.x - b.x, a.y - b.y);
        if (d < 190) {
          context.beginPath();
          context.moveTo(a.x, a.y);
          context.lineTo(b.x, b.y);
          context.strokeStyle = `rgba(255,255,255,${0.34 * (1 - d / 190)})`;
          context.lineWidth = 1;
          context.stroke();
        }
      }),
    );
    requestAnimationFrame(draw);
  };
  document.addEventListener("click", (event) => {
    for (let i = 0; i < 4; i += 1) {
      const angle = Math.random() * Math.PI * 2;
      const speed = Math.random() * 0.38 * 0.65 + 0.38 * 0.35;
      particles.push({
        x: event.clientX,
        y: event.clientY,
        vx: Math.cos(angle) * speed,
        vy: Math.sin(angle) * speed,
        r: Math.random() * 1.2 + 1.4,
      });
    }
  });
  addEventListener("resize", resize, { passive: true });
  resize();
  draw();
})();
