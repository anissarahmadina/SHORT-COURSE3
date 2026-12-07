// ===== Menu mobile =====
const toggle = document.getElementById('navToggle');
const menu = document.getElementById('navMenu');
if (toggle && menu) {
    toggle.addEventListener('click', () => menu.classList.toggle('open'));
    menu.querySelectorAll('a').forEach((a) => a.addEventListener('click', () => menu.classList.remove('open')));
}

// ===== Animasi muncul saat scroll =====
const items = document.querySelectorAll('.reveal');
if ('IntersectionObserver' in window) {
    const io = new IntersectionObserver((entries) => {
        entries.forEach((e) => {
            if (e.isIntersecting) {
                e.target.classList.add('show');
                io.unobserve(e.target);
            }
        });
    }, { threshold: 0.12 });
    items.forEach((el) => io.observe(el));
} else {
    items.forEach((el) => el.classList.add('show'));
}

// ===== Scene 3D bertema AI (Three.js) =====
(function () {
    const box = document.getElementById('ai3d');
    if (!box || typeof THREE === 'undefined') return;

    const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    const scene = new THREE.Scene();
    const camera = new THREE.PerspectiveCamera(45, 1, 0.1, 100);
    const renderer = new THREE.WebGLRenderer({ antialias: true, alpha: true });
    renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, 2));
    box.appendChild(renderer.domElement);

    // Cahaya
    scene.add(new THREE.AmbientLight(0xffffff, 0.55));
    const lOrange = new THREE.PointLight(0xf59e0b, 1.6, 30); lOrange.position.set(4, 3, 5); scene.add(lOrange);
    const lBlue = new THREE.PointLight(0x6a86ff, 1.4, 30); lBlue.position.set(-5, -2, 4); scene.add(lBlue);

    const group = new THREE.Group();
    scene.add(group);

    // Inti "otak AI"
    const core = new THREE.Mesh(
        new THREE.IcosahedronGeometry(1.2, 1),
        new THREE.MeshStandardMaterial({ color: 0x2f55e6, metalness: 0.45, roughness: 0.3, flatShading: true })
    );
    group.add(core);

    const shell = new THREE.Mesh(
        new THREE.IcosahedronGeometry(1.62, 2),
        new THREE.MeshBasicMaterial({ color: 0xf59e0b, wireframe: true, transparent: true, opacity: 0.45 })
    );
    group.add(shell);

    // Jaring neuron
    const nodes = [];
    const nodeGeo = new THREE.SphereGeometry(0.055, 12, 12);
    const nodeMat = new THREE.MeshBasicMaterial({ color: 0xffffff });
    for (let i = 0; i < 46; i++) {
        const v = new THREE.Vector3().randomDirection ? new THREE.Vector3().randomDirection() : new THREE.Vector3(Math.random() - .5, Math.random() - .5, Math.random() - .5).normalize();
        v.multiplyScalar(2.15 + Math.random() * 0.55);
        nodes.push(v);
        const m = new THREE.Mesh(nodeGeo, i % 6 === 0 ? new THREE.MeshBasicMaterial({ color: 0xf59e0b }) : nodeMat);
        m.position.copy(v);
        group.add(m);
    }
    const pts = [];
    for (let i = 0; i < nodes.length; i++) {
        for (let j = i + 1; j < nodes.length; j++) {
            if (nodes[i].distanceTo(nodes[j]) < 1.55) pts.push(nodes[i], nodes[j]);
        }
    }
    const lines = new THREE.LineSegments(
        new THREE.BufferGeometry().setFromPoints(pts),
        new THREE.LineBasicMaterial({ color: 0x9db4ff, transparent: true, opacity: 0.35 })
    );
    group.add(lines);

    // Cincin orbit + node berputar
    function makeOrbit(radius, color, tiltX, tiltY, speed) {
        const pivot = new THREE.Group();
        pivot.rotation.x = tiltX; pivot.rotation.y = tiltY;
        const ring = new THREE.Mesh(
            new THREE.TorusGeometry(radius, 0.014, 8, 140),
            new THREE.MeshBasicMaterial({ color, transparent: true, opacity: 0.75 })
        );
        const dot = new THREE.Mesh(new THREE.SphereGeometry(0.12, 16, 16), new THREE.MeshBasicMaterial({ color }));
        dot.position.set(radius, 0, 0);
        ring.add(dot);
        pivot.add(ring);
        group.add(pivot);
        return { ring, speed };
    }
    const orbits = [
        makeOrbit(2.9, 0xf59e0b, 1.25, 0.2, 0.012),
        makeOrbit(3.25, 0x7da0ff, 0.5, -0.6, -0.009),
        makeOrbit(2.55, 0xffffff, 1.9, 0.9, 0.007)
    ];

    // Partikel latar
    const pGeo = new THREE.BufferGeometry();
    const pArr = new Float32Array(300 * 3);
    for (let i = 0; i < 300; i++) {
        const r = 3.6 + Math.random() * 3.2;
        const t = Math.random() * Math.PI * 2;
        const p = Math.acos(2 * Math.random() - 1);
        pArr[i * 3] = r * Math.sin(p) * Math.cos(t);
        pArr[i * 3 + 1] = r * Math.sin(p) * Math.sin(t);
        pArr[i * 3 + 2] = r * Math.cos(p);
    }
    pGeo.setAttribute('position', new THREE.BufferAttribute(pArr, 3));
    const particles = new THREE.Points(pGeo, new THREE.PointsMaterial({ color: 0xcdd8ff, size: 0.045, transparent: true, opacity: 0.8 }));
    scene.add(particles);

    // Ukuran responsif
    function resize() {
        const w = box.clientWidth || 300;
        const h = box.clientHeight || 300;
        renderer.setSize(w, h, false);
        camera.aspect = w / h;
        camera.position.z = w < 420 ? 10.5 : (w < 640 ? 9.2 : 8.2);
        camera.updateProjectionMatrix();
    }
    resize();
    if ('ResizeObserver' in window) new ResizeObserver(resize).observe(box);
    window.addEventListener('resize', resize);

    // Interaksi mouse / sentuhan
    let tx = 0, ty = 0;
    function pointer(x, y) {
        const r = box.getBoundingClientRect();
        tx = ((x - r.left) / r.width - 0.5) * 0.9;
        ty = ((y - r.top) / r.height - 0.5) * 0.6;
    }
    box.parentElement.addEventListener('mousemove', (e) => pointer(e.clientX, e.clientY));
    box.parentElement.addEventListener('touchmove', (e) => pointer(e.touches[0].clientX, e.touches[0].clientY), { passive: true });
    box.parentElement.addEventListener('mouseleave', () => { tx = 0; ty = 0; });

    // Animasi
    let visible = true;
    if ('IntersectionObserver' in window) {
        new IntersectionObserver((en) => { visible = en[0].isIntersecting; }).observe(box);
    }
    let t = 0;
    function loop() {
        requestAnimationFrame(loop);
        if (!visible) return;
        t += 0.01;
        if (!reduce) {
            core.rotation.y += 0.006; core.rotation.x += 0.003;
            shell.rotation.y -= 0.004; shell.rotation.z += 0.002;
            lines.rotation.y += 0.0015;
            particles.rotation.y += 0.0008;
            orbits.forEach((o) => { o.ring.rotation.z += o.speed; });
            const s = 1 + Math.sin(t * 2) * 0.025;
            core.scale.set(s, s, s);
        }
        group.rotation.y += (tx - group.rotation.y) * 0.05;
        group.rotation.x += (ty - group.rotation.x) * 0.05;
        renderer.render(scene, camera);
    }
    loop();
})();

// ===== Tombol layar penuh pada pembaca materi =====
(function () {
    const btn = document.getElementById('fsBtn');
    const reader = document.getElementById('reader');
    if (!btn || !reader) return;

    if (!reader.requestFullscreen) { btn.style.display = 'none'; return; }

    const label = btn.querySelector('span');
    btn.addEventListener('click', () => {
        if (document.fullscreenElement) document.exitFullscreen();
        else reader.requestFullscreen();
    });
    document.addEventListener('fullscreenchange', () => {
        label.textContent = document.fullscreenElement ? 'Keluar' : 'Layar Penuh';
    });
})();

// ===== Efek tilt 3D mengikuti kursor pada kartu =====
(function () {
    if (window.matchMedia('(hover: none)').matches) return;
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

    document.querySelectorAll('.tilt').forEach((card) => {
        let raf = null;

        card.addEventListener('mousemove', (e) => {
            const r = card.getBoundingClientRect();
            const x = (e.clientX - r.left) / r.width - 0.5;
            const y = (e.clientY - r.top) / r.height - 0.5;
            cancelAnimationFrame(raf);
            raf = requestAnimationFrame(() => {
                card.style.transition = 'transform .08s ease-out';
                card.style.transform =
                    'perspective(900px) rotateY(' + (x * 14) + 'deg) rotateX(' + (-y * 14) + 'deg) translateY(-8px)';
            });
        });

        card.addEventListener('mouseleave', () => {
            cancelAnimationFrame(raf);
            card.style.transition = 'transform .5s ease';
            card.style.transform = '';
        });
    });
})();