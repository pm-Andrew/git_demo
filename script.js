// Simple graph visualization
(function () {
    const canvas = document.getElementById('graph-canvas');
    const ctx = canvas.getContext('2d');
    const dpr = window.devicePixelRatio || 1;

    function resize() {
        const rect = canvas.getBoundingClientRect();
        canvas.width = rect.width * dpr;
        canvas.height = rect.height * dpr;
        ctx.scale(dpr, dpr);
        draw();
    }

    const notes = NOTES_DATA;
    const current = CURRENT_NOTE;
    const W = () => canvas.getBoundingClientRect().width;
    const H = () => canvas.getBoundingClientRect().height;

    // Assign fixed positions
    const positions = {};
    notes.forEach((n, i) => {
        const angle = (i / notes.length) * Math.PI * 2;
        const r = Math.min(W(), H()) * 0.32;
        positions[n.id] = {
            x: W() / 2 + Math.cos(angle) * r,
            y: H() / 2 + Math.sin(angle) * r
        };
    });

    function draw() {
        const w = W(),
            h = H();
        ctx.clearRect(0, 0, w, h);

        // Edges
        notes.forEach(n => {
            n.links.forEach(lk => {
                if (!positions[lk]) return;
                ctx.beginPath();
                ctx.moveTo(positions[n.id].x, positions[n.id].y);
                ctx.lineTo(positions[lk].x, positions[lk].y);
                ctx.strokeStyle = n.id === current || lk === current ? 'rgba(167,139,250,0.4)' : 'rgba(255,255,255,0.06)';
                ctx.lineWidth = n.id === current || lk === current ? 1.5 : 1;
                ctx.stroke();
            });
        });

        // Nodes
        notes.forEach(n => {
            const pos = positions[n.id];
            const isCurrent = n.id === current;
            const isLinked = notes.find(x => x.id === current)?.links.includes(n.id);

            const r = isCurrent ? 7 : 4.5;
            ctx.beginPath();
            ctx.arc(pos.x, pos.y, r, 0, Math.PI * 2);
            ctx.fillStyle = isCurrent ? '#a78bfa' : isLinked ? '#6ee7b7' : '#4a4540';
            ctx.fill();

            if (isCurrent || isLinked) {
                ctx.font = `${isCurrent ? 11 : 10}px DM Sans, sans-serif`;
                ctx.fillStyle = isCurrent ? '#c4b5fd' : '#9ca3af';
                ctx.textAlign = 'center';
                ctx.fillText(n.title.split(' ').slice(0, 2).join(' '), pos.x, pos.y - r - 4);
            }
        });
    }

    window.addEventListener('resize', resize);
    resize();

    // Click nodes
    canvas.addEventListener('click', e => {
        const rect = canvas.getBoundingClientRect();
        const mx = e.clientX - rect.left;
        const my = e.clientY - rect.top;
        notes.forEach(n => {
            const p = positions[n.id];
            if (Math.hypot(p.x - mx, p.y - my) < 10) {
                window.location.href = '?note=' + n.id;
            }
        });
    });
})();