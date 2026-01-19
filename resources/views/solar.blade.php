<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>SOLAR SYSTEM · UX/UI FRONTEND SHOWCASE</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/animejs/3.2.1/anime.min.js"></script>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;500;700&family=JetBrains+Mono:wght@400&display=swap');

        :root {
            --accent: #ffd28f;
            --glass: rgba(255, 255, 255, 0.07);
            --border: rgba(255, 255, 255, 0.12);
        }

        body {
            margin: 0;
            background: radial-gradient(circle at center, #050505, #000 75%);
            overflow: hidden;
            font-family: 'Inter', system-ui, sans-serif;
            color: #fff;
        }

        #canvas-container {
            position: fixed;
            inset: 0;
        }

        /* UI */
        .ui {
            position: fixed;
            inset: 0;
            z-index: 20;
            pointer-events: none;
        }

        .vignette {
            position: absolute;
            inset: 0;
            background: radial-gradient(circle, transparent 45%, rgba(0, 0, 0, 0.9) 100%);
        }

        .header {
            position: absolute;
            top: 24px;
            left: 24px;
        }

        .title {
            font-size: 14px;
            letter-spacing: 4px;
            font-weight: 700;
            color: var(--accent);
        }

        .subtitle {
            font-size: 11px;
            letter-spacing: 2px;
            opacity: 0.6;
            margin-top: 6px;
        }

        /* Control panel */
        .panel {
            position: absolute;
            top: 24px;
            right: 24px;
            background: var(--glass);
            backdrop-filter: blur(14px);
            border: 1px solid var(--border);
            padding: 14px;
            display: grid;
            gap: 10px;
            pointer-events: auto;
        }

        .btn {
            padding: 8px 14px;
            font-size: 11px;
            letter-spacing: 2px;
            border: 1px solid var(--border);
            cursor: pointer;
            transition: all .25s ease;
        }

        .btn:hover {
            background: rgba(255, 255, 255, 0.12);
            color: var(--accent);
        }

        /* Info bar */
        .info {
            position: absolute;
            bottom: 24px;
            left: 24px;
            display: flex;
            gap: 18px;
            font-family: 'JetBrains Mono', monospace;
            font-size: 11px;
        }

        .card {
            background: var(--glass);
            border: 1px solid var(--border);
            backdrop-filter: blur(12px);
            padding: 10px 14px;
        }

        .card span {
            display: block;
            font-size: 9px;
            opacity: 0.4;
            letter-spacing: 2px;
        }
    </style>
</head>

<body>

    <div id="canvas-container"></div>

    <div class="ui">
        <div class="vignette"></div>

        <div class="header">
            <div class="title">SOLAR SYSTEM</div>
            <div class="subtitle">REALISTIC SCALE · UX/UI · THREE.JS</div>
        </div>

        <div class="panel">
            <a href="/" class="btn" id="btn-home-link" style="text-decoration:none; display:block; text-align:center;">RETURN TO BASE</a>
            <div class="btn" id="btn-home">RESET CAM</div>
            <div class="btn" id="btn-pause">PAUSE SIM</div>
            <div class="btn" id="btn-orbit">TOGGLE ORBITS</div>
            <div class="btn" id="btn-quality">TOGGLE QUALITY</div>

        </div>

        <div class="info">
            <div class="card">
                <span>TIME</span>
                <strong id="time">0.00</strong>
            </div>
            <div class="card">
                <span>BODIES</span>
                <strong id="count">0</strong>
            </div>
            <div class="card">
                <span>STATE</span>
                <strong id="state">NORMAL</strong>
            </div>
        </div>
    </div>

    <script type="importmap">
        {
  "imports": {
    "three": "https://unpkg.com/three@0.160.0/build/three.module.js",
    "three/addons/": "https://unpkg.com/three@0.160.0/examples/jsm/"
  }
}
</script>

    <script type="module">
        import * as THREE from 'three';
        import {
            OrbitControls
        } from 'three/addons/controls/OrbitControls.js';
        import {
            EffectComposer
        } from 'three/addons/postprocessing/EffectComposer.js';
        import {
            RenderPass
        } from 'three/addons/postprocessing/RenderPass.js';
        import {
            UnrealBloomPass
        } from 'three/addons/postprocessing/UnrealBloomPass.js';

        let scene, camera, renderer, composer, controls;
        let paused = false;
        let showOrbits = true;
        let lowQuality = false;
        const clock = new THREE.Clock();

        const rotators = [];
        const orbitRings = [];

        // HOME CAMERA POSITION (for UX "Back to overview")
        const HOME_CAMERA = {
            x: 0,
            y: 2500,
            z: 18000
        };

        /* INIT */
        init();
        animate();

        function init() {
            scene = new THREE.Scene();

            camera = new THREE.PerspectiveCamera(50, innerWidth / innerHeight, 10, 200000);
            camera.position.set(HOME_CAMERA.x, HOME_CAMERA.y, HOME_CAMERA.z);

            renderer = new THREE.WebGLRenderer({
                antialias: true
            });
            renderer.setSize(innerWidth, innerHeight);
            renderer.setPixelRatio(Math.min(devicePixelRatio, 2));
            renderer.toneMapping = THREE.ACESFilmicToneMapping;
            document.getElementById('canvas-container').appendChild(renderer.domElement);

            composer = new EffectComposer(renderer);
            composer.addPass(new RenderPass(scene, camera));
            composer.addPass(new UnrealBloomPass(
                new THREE.Vector2(innerWidth, innerHeight),
                1.6, 0.45, 0.85
            ));

            controls = new OrbitControls(camera, renderer.domElement);
            controls.enableDamping = true;
            controls.enablePan = false;

            createSun();
            createPlanets();
            createStars();

            document.getElementById('count').textContent = rotators.length;

            setupUI();
            window.addEventListener('resize', onResize);
        }

        /* OBJECTS */
        function createSun() {
            const sun = new THREE.Points(
                particleSphere(42000, 900),
                new THREE.PointsMaterial({
                    size: 14,
                    color: 0xffe3a3,
                    blending: THREE.AdditiveBlending,
                    transparent: true,
                    depthWrite: false
                })
            );
            scene.add(sun);
            rotators.push({
                obj: sun,
                speed: 0.0004
            });
        }

        function createPlanets() {
            const planets = [{
                    r: 2200,
                    s: 18,
                    c: 0xb5b5b5,
                    speed: 0.03,
                    ring: false
                },
                {
                    r: 3000,
                    s: 26,
                    c: 0xffb36a,
                    speed: 0.022,
                    ring: false
                },
                {
                    r: 3800,
                    s: 28,
                    c: 0x4aa8ff,
                    speed: 0.018,
                    ring: false
                },
                {
                    r: 4600,
                    s: 22,
                    c: 0xff6b5a,
                    speed: 0.015,
                    ring: false
                },
                {
                    r: 6500,
                    s: 90,
                    c: 0xffc477,
                    speed: 0.007,
                    ring: true
                } // SATURN-LIKE
            ];

            planets.forEach(p => {
                const orbit = new THREE.Group();

                const planet = new THREE.Points(
                    particleSphere(Math.floor(p.s * 120), p.s),
                    new THREE.PointsMaterial({
                        size: 5,
                        color: p.c,
                        transparent: true,
                        opacity: 0.95
                    })
                );
                planet.position.x = p.r;
                orbit.add(planet);

                // RINGS (Saturn-style)
                if (p.ring) {
                    const ring = createRing(p.s * 1.4, p.s * 2.4);
                    ring.rotation.x = Math.PI / 2.2;
                    planet.add(ring);
                }

                scene.add(orbit);
                rotators.push({
                    obj: orbit,
                    speed: p.speed
                });
                orbitRings.push(drawOrbit(p.r));
            });
        }

        /* RINGS */
        function createRing(inner, outer) {
            const geo = new THREE.RingGeometry(inner, outer, 128);
            const mat = new THREE.MeshBasicMaterial({
                color: 0xd8cfa8,
                transparent: true,
                opacity: 0.45,
                side: THREE.DoubleSide
            });
            return new THREE.Mesh(geo, mat);
        }

        /* STARS */
        function createStars() {
            const count = 200000;
            const pos = new Float32Array(count * 3);
            for (let i = 0; i < pos.length; i++) pos[i] = (Math.random() - 0.5) * 150000;

            const geo = new THREE.BufferGeometry();
            geo.setAttribute('position', new THREE.BufferAttribute(pos, 3));

            scene.add(new THREE.Points(
                geo,
                new THREE.PointsMaterial({
                    size: 2,
                    color: 0xffffff,
                    opacity: 0.35,
                    transparent: true
                })
            ));
        }

        /* ORBIT RING */
        function drawOrbit(radius) {
            const pts = [];
            for (let i = 0; i <= 256; i++) {
                const a = (i / 256) * Math.PI * 2;
                pts.push(new THREE.Vector3(Math.cos(a) * radius, 0, Math.sin(a) * radius));
            }
            const line = new THREE.Line(
                new THREE.BufferGeometry().setFromPoints(pts),
                new THREE.LineBasicMaterial({
                    color: 0xffffff,
                    transparent: true,
                    opacity: 0.08
                })
            );
            scene.add(line);
            return line;
        }

        /* UTILS */
        function particleSphere(count, radius) {
            const pos = new Float32Array(count * 3);
            for (let i = 0; i < count; i++) {
                const r = Math.random() ** 0.45 * radius;
                const a = Math.random() * Math.PI * 2;
                const p = Math.acos(2 * Math.random() - 1);
                pos[i * 3] = r * Math.sin(p) * Math.cos(a);
                pos[i * 3 + 1] = r * Math.cos(p);
                pos[i * 3 + 2] = r * Math.sin(p) * Math.sin(a);
            }
            const g = new THREE.BufferGeometry();
            g.setAttribute('position', new THREE.BufferAttribute(pos, 3));
            return g;
        }

        /* UI */
        function setupUI() {
            document.getElementById('btn-home').onclick = () => {
                anime({
                    targets: camera.position,
                    x: HOME_CAMERA.x,
                    y: HOME_CAMERA.y,
                    z: HOME_CAMERA.z,
                    duration: 1600,
                    easing: 'easeInOutExpo'
                });
            };

            document.getElementById('btn-pause').onclick = () => {
                paused = !paused;
                document.getElementById('state').textContent = paused ? 'PAUSED' : 'NORMAL';
            };

            document.getElementById('btn-orbit').onclick = e => {
                showOrbits = !showOrbits;
                orbitRings.forEach(o => o.visible = showOrbits);
                e.target.textContent = showOrbits ? 'HIDE ORBITS' : 'SHOW ORBITS';
            };

            document.getElementById('btn-quality').onclick = e => {
                lowQuality = !lowQuality;
                composer.passes[1].strength = lowQuality ? 0.6 : 1.6;
                e.target.textContent = lowQuality ? 'HIGH QUALITY' : 'LOW QUALITY';
            };
        }

        /* LOOP */
        function animate() {
            requestAnimationFrame(animate);
            if (!paused) {
                rotators.forEach(o => o.obj.rotation.y += o.speed);
            }
            document.getElementById('time').textContent = clock.getElapsedTime().toFixed(2);
            controls.update();
            composer.render();
        }

        /* RESIZE */
        function onResize() {
            camera.aspect = innerWidth / innerHeight;
            camera.updateProjectionMatrix();
            renderer.setSize(innerWidth, innerHeight);
            composer.setSize(innerWidth, innerHeight);
        }
    </script>

</body>

</html>