import * as THREE from 'three';
import { RoomEnvironment } from 'three/examples/jsm/environments/RoomEnvironment.js';

const prefersReducedMotion = () =>
    window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

function hasWebGL() {
    try {
        const canvas = document.createElement('canvas');
        return !!(
            window.WebGLRenderingContext &&
            (canvas.getContext('webgl2') || canvas.getContext('webgl'))
        );
    } catch {
        return false;
    }
}

/**
 * Generates a high-DPI luxury cosmetic label texture for the 3D bottle.
 */
function createBottleLabelTexture({
    brand = 'KADIS',
    subtitle = 'ELIXIR BOTANIQUE',
    detail = 'SÉRUM LUMIÈRE · 50 ML',
    origin = 'MINSK · EST. 2013',
    bg = '#FBF6EE',
    accent = '#C9A06A',
    ink = '#1E0F12',
} = {}) {
    const canvas = document.createElement('canvas');
    canvas.width = 1024;
    canvas.height = 1024;
    const ctx = canvas.getContext('2d');

    // Warm ivory paper stock background
    ctx.fillStyle = bg;
    ctx.fillRect(0, 0, canvas.width, canvas.height);

    // Subtle woven paper grain
    ctx.fillStyle = 'rgba(168, 130, 62, 0.035)';
    for (let i = 0; i < 600; i++) {
        const x = Math.random() * canvas.width;
        const y = Math.random() * canvas.height;
        ctx.fillRect(x, y, 2, 2);
    }

    // Outer & inner hairline champagne borders
    ctx.strokeStyle = accent;
    ctx.lineWidth = 4;
    ctx.strokeRect(56, 72, canvas.width - 112, canvas.height - 144);
    ctx.lineWidth = 1.5;
    ctx.strokeRect(72, 88, canvas.width - 144, canvas.height - 176);

    // Top ornament
    ctx.fillStyle = accent;
    ctx.font = '400 28px Georgia, serif';
    ctx.textAlign = 'center';
    ctx.fillText('✦', canvas.width / 2, 165);

    // Brand wordmark
    ctx.fillStyle = ink;
    ctx.font = '300 118px "Cormorant Garamond", Georgia, serif';
    ctx.fillText(brand, canvas.width / 2, 370);

    // Hairline divider
    ctx.strokeStyle = accent;
    ctx.lineWidth = 2;
    ctx.beginPath();
    ctx.moveTo(canvas.width / 2 - 110, 425);
    ctx.lineTo(canvas.width / 2 + 110, 425);
    ctx.stroke();

    // Subtitle
    ctx.fillStyle = accent;
    ctx.font = '500 32px "Jost", sans-serif';
    ctx.fillText(subtitle, canvas.width / 2, 515);

    // Detail line
    ctx.fillStyle = 'rgba(30, 15, 18, 0.72)';
    ctx.font = '400 26px "Jost", sans-serif';
    ctx.fillText(detail, canvas.width / 2, 620);

    // Origin footer
    ctx.fillStyle = 'rgba(122, 90, 98, 0.85)';
    ctx.font = '400 22px "Jost", sans-serif';
    ctx.fillText(origin, canvas.width / 2, 855);

    const texture = new THREE.CanvasTexture(canvas);
    texture.colorSpace = THREE.SRGBColorSpace;
    texture.anisotropy = 8;
    return texture;
}

/**
 * Generates an embossed gold medallion texture for the cream jar lid.
 */
function createLidEmblemTexture() {
    const canvas = document.createElement('canvas');
    canvas.width = 512;
    canvas.height = 512;
    const ctx = canvas.getContext('2d');

    const grad = ctx.createRadialGradient(256, 256, 20, 256, 256, 256);
    grad.addColorStop(0, '#DFBE87');
    grad.addColorStop(0.65, '#C9A06A');
    grad.addColorStop(1, '#9E793D');
    ctx.fillStyle = grad;
    ctx.fillRect(0, 0, 512, 512);

    ctx.strokeStyle = 'rgba(255, 246, 230, 0.55)';
    ctx.lineWidth = 3;
    ctx.beginPath();
    ctx.arc(256, 256, 210, 0, Math.PI * 2);
    ctx.stroke();

    ctx.strokeStyle = 'rgba(30, 15, 18, 0.25)';
    ctx.lineWidth = 1.5;
    ctx.beginPath();
    ctx.arc(256, 256, 194, 0, Math.PI * 2);
    ctx.stroke();

    ctx.fillStyle = '#2B1318';
    ctx.font = '400 68px "Cormorant Garamond", Georgia, serif';
    ctx.textAlign = 'center';
    ctx.textBaseline = 'middle';
    ctx.fillText('KADIS', 256, 244);

    ctx.font = '400 18px "Jost", sans-serif';
    ctx.fillStyle = 'rgba(43, 19, 24, 0.72)';
    ctx.fillText('BOTANICAL LUXURY', 256, 298);

    const texture = new THREE.CanvasTexture(canvas);
    texture.colorSpace = THREE.SRGBColorSpace;
    texture.anisotropy = 8;
    return texture;
}

/**
 * Shared studio renderer + lighting + pointer drag/parallax rig.
 */
function createStudioStage(container, { cameraZ = 6.2, fov = 36 } = {}) {
    if (!container || !hasWebGL()) return null;

    const width = container.clientWidth || 480;
    const height = container.clientHeight || 480;

    const scene = new THREE.Scene();
    const camera = new THREE.PerspectiveCamera(fov, width / height, 0.1, 100);
    camera.position.set(0, 0.15, cameraZ);

    const renderer = new THREE.WebGLRenderer({
        antialias: true,
        alpha: true,
        powerPreference: 'high-performance',
    });
    renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, 2));
    renderer.setSize(width, height);
    renderer.toneMapping = THREE.ACESFilmicToneMapping;
    renderer.toneMappingExposure = 1.18;
    renderer.outputColorSpace = THREE.SRGBColorSpace;

    // Clear fallback if any and mount canvas
    const existingCanvas = container.querySelector('canvas');
    if (existingCanvas) existingCanvas.remove();
    renderer.domElement.className = 'scene3d-canvas';
    renderer.domElement.setAttribute('aria-hidden', 'true');
    container.appendChild(renderer.domElement);

    // Studio reflection environment
    const pmrem = new THREE.PMREMGenerator(renderer);
    const envTexture = pmrem.fromScene(new RoomEnvironment(), 0.04).texture;
    scene.environment = envTexture;

    // Luxury warm key + rose rim + champagne fill lighting
    const ambient = new THREE.AmbientLight(0xfff4e6, 0.55);
    scene.add(ambient);

    const keyLight = new THREE.DirectionalLight(0xffe6c2, 2.2);
    keyLight.position.set(4.5, 6.5, 5.5);
    scene.add(keyLight);

    const rimLight = new THREE.PointLight(0xe8a8b8, 3.2, 18);
    rimLight.position.set(-4.2, 2.0, -3.5);
    scene.add(rimLight);

    const goldFill = new THREE.PointLight(0xd9ae70, 2.4, 16);
    goldFill.position.set(3.8, -2.5, 3.2);
    scene.add(goldFill);

    // Interactive state
    const state = {
        isVisible: true,
        isPaused: prefersReducedMotion(),
        isDragging: false,
        dragStartX: 0,
        dragStartY: 0,
        userRotY: 0,
        userRotX: 0,
        targetRotY: 0,
        targetRotX: 0,
        pointerX: 0,
        pointerY: 0,
        rafId: null,
        clock: new THREE.Clock(),
        elapsed: 0,
    };

    const onPointerDown = (e) => {
        state.isDragging = true;
        state.dragStartX = e.clientX;
        state.dragStartY = e.clientY;
        container.classList.add('is-dragging');
    };

    const onPointerMove = (e) => {
        const rect = container.getBoundingClientRect();
        if (rect.width > 0 && rect.height > 0) {
            state.pointerX = ((e.clientX - rect.left) / rect.width - 0.5) * 2;
            state.pointerY = ((e.clientY - rect.top) / rect.height - 0.5) * 2;
        }
        if (state.isDragging) {
            const dx = e.clientX - state.dragStartX;
            const dy = e.clientY - state.dragStartY;
            state.dragStartX = e.clientX;
            state.dragStartY = e.clientY;
            state.targetRotY += dx * 0.011;
            state.targetRotX = THREE.MathUtils.clamp(state.targetRotX + dy * 0.008, -0.55, 0.55);
        }
    };

    const onPointerUp = () => {
        state.isDragging = false;
        container.classList.remove('is-dragging');
    };

    const onDoubleClick = () => {
        state.targetRotX = 0;
        state.targetRotY = 0;
    };

    renderer.domElement.addEventListener('pointerdown', onPointerDown);
    window.addEventListener('pointermove', onPointerMove, { passive: true });
    window.addEventListener('pointerup', onPointerUp, { passive: true });
    renderer.domElement.addEventListener('dblclick', onDoubleClick);

    // ResizeObserver for crisp responsive framing
    const resizeObserver = new ResizeObserver((entries) => {
        for (const entry of entries) {
            const w = Math.max(1, Math.floor(entry.contentRect.width));
            const h = Math.max(1, Math.floor(entry.contentRect.height));
            camera.aspect = w / h;
            camera.updateProjectionMatrix();
            renderer.setSize(w, h);
        }
    });
    resizeObserver.observe(container);

    // Pause rendering when scrolled out of viewport (with 200px preload margin)
    const intersectionObserver = new IntersectionObserver(
        (entries) => {
            state.isVisible = entries[0]?.isIntersecting ?? true;
            if (state.isVisible) {
                state.clock.getDelta();
                renderer.render(scene, camera);
            }
        },
        { threshold: 0.01, rootMargin: '200px 0px' }
    );
    intersectionObserver.observe(container);

    const dispose = () => {
        if (state.rafId) cancelAnimationFrame(state.rafId);
        resizeObserver.disconnect();
        intersectionObserver.disconnect();
        renderer.domElement.removeEventListener('pointerdown', onPointerDown);
        window.removeEventListener('pointermove', onPointerMove);
        window.removeEventListener('pointerup', onPointerUp);
        renderer.domElement.removeEventListener('dblclick', onDoubleClick);
        pmrem.dispose();
        envTexture.dispose();
        renderer.dispose();
    };

    return { scene, camera, renderer, state, dispose };
}

/**
 * Builds the Hero 3D Luxury Serum Flacon with floating droplets & golden rings.
 */
export function initHeroSerumScene(container, options = {}) {
    const stage = createStudioStage(container, { cameraZ: 6.4, fov: 35 });
    if (!stage) return null;

    const { scene, camera, renderer, state } = stage;
    const root = new THREE.Group();
    scene.add(root);

    const accentTint = options.tint || 0xe2b1bc;
    const liquidColor = options.liquidColor || 0xd89f5c;

    // 1. Sculpted outer glass bottle via LatheGeometry
    const bottleProfile = [
        new THREE.Vector2(0.0, -1.45),
        new THREE.Vector2(0.76, -1.45),
        new THREE.Vector2(0.86, -1.36),
        new THREE.Vector2(0.88, -1.15),
        new THREE.Vector2(0.88, 0.55),
        new THREE.Vector2(0.84, 0.78),
        new THREE.Vector2(0.62, 0.96),
        new THREE.Vector2(0.36, 1.06),
        new THREE.Vector2(0.34, 1.24),
    ];
    const bottleGeo = new THREE.LatheGeometry(bottleProfile, 64);
    const glassMat = new THREE.MeshPhysicalMaterial({
        color: accentTint,
        metalness: 0.04,
        roughness: 0.08,
        transmission: 0.78,
        ior: 1.52,
        thickness: 0.75,
        clearcoat: 1.0,
        clearcoatRoughness: 0.06,
        attenuationColor: new THREE.Color(0xc98a98),
        attenuationDistance: 2.2,
    });
    const bottleMesh = new THREE.Mesh(bottleGeo, glassMat);
    root.add(bottleMesh);

    // 2. Heavy glass base refraction plinth
    const baseGeo = new THREE.CylinderGeometry(0.82, 0.8, 0.24, 48);
    const baseMat = new THREE.MeshPhysicalMaterial({
        color: 0xf7edd8,
        roughness: 0.12,
        metalness: 0.05,
        transmission: 0.65,
        ior: 1.5,
        thickness: 0.5,
    });
    const baseMesh = new THREE.Mesh(baseGeo, baseMat);
    baseMesh.position.y = -1.31;
    root.add(baseMesh);

    // 3. Inner golden-amber serum liquid core
    const liquidGeo = new THREE.CylinderGeometry(0.76, 0.76, 1.62, 48);
    const liquidMat = new THREE.MeshPhysicalMaterial({
        color: liquidColor,
        emissive: new THREE.Color(0x6b3e12),
        emissiveIntensity: 0.22,
        roughness: 0.16,
        metalness: 0.12,
        clearcoat: 0.8,
        transparent: true,
        opacity: 0.88,
    });
    const liquidMesh = new THREE.Mesh(liquidGeo, liquidMat);
    liquidMesh.position.y = -0.35;
    root.add(liquidMesh);

    // 4. Curved front luxury label
    const labelGeo = new THREE.CylinderGeometry(0.892, 0.892, 1.18, 48, 1, true, -Math.PI * 0.34, Math.PI * 0.68);
    const labelTex = createBottleLabelTexture({
        brand: options.brand || 'KADIS',
        subtitle: options.subtitle || 'ELIXIR BOTANIQUE',
        detail: options.detail || 'SÉRUM LUMIÈRE · 50 ML',
    });
    const labelMat = new THREE.MeshStandardMaterial({
        map: labelTex,
        roughness: 0.55,
        metalness: 0.08,
    });
    const labelMesh = new THREE.Mesh(labelGeo, labelMat);
    labelMesh.position.y = -0.32;
    root.add(labelMesh);

    // 5. Brushed champagne-gold metallic collar
    const goldMat = new THREE.MeshPhysicalMaterial({
        color: 0xd8b174,
        metalness: 0.94,
        roughness: 0.2,
        clearcoat: 0.45,
        clearcoatRoughness: 0.18,
    });

    const collarGeo = new THREE.CylinderGeometry(0.41, 0.44, 0.34, 48);
    const collarMesh = new THREE.Mesh(collarGeo, goldMat);
    collarMesh.position.y = 1.24;
    root.add(collarMesh);

    // Decorative gold ring accent on collar
    const collarRingGeo = new THREE.TorusGeometry(0.43, 0.022, 16, 48);
    const collarRing = new THREE.Mesh(collarRingGeo, goldMat);
    collarRing.rotation.x = Math.PI / 2;
    collarRing.position.y = 1.1;
    root.add(collarRing);

    // 6. Sculpted dropper bulb (matte pearl-ivory)
    const bulbProfile = [
        new THREE.Vector2(0.0, 1.98),
        new THREE.Vector2(0.14, 1.96),
        new THREE.Vector2(0.24, 1.84),
        new THREE.Vector2(0.25, 1.54),
        new THREE.Vector2(0.29, 1.4),
    ];
    const bulbGeo = new THREE.LatheGeometry(bulbProfile, 40);
    const bulbMat = new THREE.MeshStandardMaterial({
        color: 0xf7edd8,
        roughness: 0.48,
        metalness: 0.04,
    });
    const bulbMesh = new THREE.Mesh(bulbGeo, bulbMat);
    root.add(bulbMesh);

    // Internal glass pipette rod
    const pipetteGeo = new THREE.CylinderGeometry(0.055, 0.032, 2.05, 20);
    const pipetteMat = new THREE.MeshPhysicalMaterial({
        color: 0xffffff,
        roughness: 0.05,
        transmission: 0.9,
        ior: 1.5,
        transparent: true,
        opacity: 0.55,
    });
    const pipette = new THREE.Mesh(pipetteGeo, pipetteMat);
    pipette.position.y = 0.02;
    root.add(pipette);

    // 7. Delicate orbiting champagne-gold halo rings
    const haloGroup = new THREE.Group();
    const halo1 = new THREE.Mesh(
        new THREE.TorusGeometry(1.75, 0.012, 16, 96),
        goldMat
    );
    halo1.rotation.set(Math.PI * 0.38, Math.PI * 0.12, 0);
    haloGroup.add(halo1);

    const halo2 = new THREE.Mesh(
        new THREE.TorusGeometry(2.08, 0.008, 12, 96),
        new THREE.MeshStandardMaterial({
            color: 0xe8c4c4,
            metalness: 0.8,
            roughness: 0.25,
            transparent: true,
            opacity: 0.7,
        })
    );
    halo2.rotation.set(-Math.PI * 0.32, Math.PI * 0.24, 0.2);
    haloGroup.add(halo2);
    scene.add(haloGroup);

    // 8. Floating lustrous pearls & golden serum droplets
    const droplets = [];
    const pearlMat = new THREE.MeshPhysicalMaterial({
        color: 0xf5dce0,
        roughness: 0.14,
        metalness: 0.15,
        clearcoat: 1.0,
        iridescence: 0.65,
    });
    const amberDropMat = new THREE.MeshPhysicalMaterial({
        color: 0xe2b26b,
        roughness: 0.08,
        metalness: 0.25,
        clearcoat: 1.0,
        transmission: 0.45,
    });

    const dropletConfigs = [
        { pos: [-1.55, 0.85, 0.45], r: 0.16, mat: pearlMat, speed: 1.1, phase: 0.2 },
        { pos: [1.62, 0.45, -0.35], r: 0.13, mat: amberDropMat, speed: 1.35, phase: 1.7 },
        { pos: [1.35, -0.95, 0.65], r: 0.19, mat: pearlMat, speed: 0.95, phase: 2.9 },
        { pos: [-1.38, -0.78, -0.45], r: 0.11, mat: amberDropMat, speed: 1.45, phase: 4.1 },
        { pos: [0.55, 1.65, -0.75], r: 0.09, mat: amberDropMat, speed: 1.2, phase: 5.0 },
        { pos: [-0.85, 1.45, 0.72], r: 0.08, mat: pearlMat, speed: 1.5, phase: 3.4 },
    ];

    dropletConfigs.forEach((cfg) => {
        const mesh = new THREE.Mesh(new THREE.SphereGeometry(cfg.r, 32, 32), cfg.mat);
        mesh.position.set(...cfg.pos);
        scene.add(mesh);
        droplets.push({ mesh, baseY: cfg.pos[1], speed: cfg.speed, phase: cfg.phase });
    });

    // 9. Warm golden botanical stardust particles
    const particleCount = 72;
    const positions = new Float32Array(particleCount * 3);
    for (let i = 0; i < particleCount; i++) {
        const radius = 1.6 + Math.random() * 2.1;
        const theta = Math.random() * Math.PI * 2;
        const y = (Math.random() - 0.5) * 4.4;
        positions[i * 3] = Math.cos(theta) * radius;
        positions[i * 3 + 1] = y;
        positions[i * 3 + 2] = Math.sin(theta) * radius;
    }
    const particleGeo = new THREE.BufferGeometry();
    particleGeo.setAttribute('position', new THREE.BufferAttribute(positions, 3));
    const particleMat = new THREE.PointsMaterial({
        color: 0xe6c387,
        size: 0.045,
        transparent: true,
        opacity: 0.65,
        blending: THREE.AdditiveBlending,
        depthWrite: false,
    });
    const particles = new THREE.Points(particleGeo, particleMat);
    scene.add(particles);

    // Subtle initial luxury tilt
    root.rotation.z = -0.07;

    const animate = () => {
        state.rafId = requestAnimationFrame(animate);
        if (!state.isVisible) return;

        const dt = Math.min(state.clock.getDelta(), 0.05);
        if (!state.isPaused) {
            state.elapsed += dt;
        }
        const t = state.elapsed;

        // Smooth damping toward pointer + drag target
        state.userRotY += (state.targetRotY - state.userRotY) * 0.08;
        state.userRotX += (state.targetRotX - state.userRotX) * 0.08;

        const autoSpin = state.isPaused ? 0 : t * 0.38;
        root.rotation.y = autoSpin + state.userRotY + state.pointerX * 0.22;
        root.rotation.x = state.userRotX + state.pointerY * 0.12;
        root.position.y = Math.sin(t * 1.25) * 0.12;

        haloGroup.rotation.y = -t * 0.22 + state.pointerX * 0.18;
        haloGroup.rotation.x = Math.sin(t * 0.5) * 0.08 + state.pointerY * 0.1;

        droplets.forEach((d) => {
            d.mesh.position.y = d.baseY + Math.sin(t * d.speed + d.phase) * 0.14;
        });

        particles.rotation.y = t * 0.08;

        renderer.render(scene, camera);
    };

    animate();

    return {
        setPaused(paused) {
            state.isPaused = !!paused;
        },
        isPaused() {
            return state.isPaused;
        },
        dispose: stage.dispose,
    };
}

/**
 * Builds the Story Section 3D Sculpted Luxury Cream Jar with rotating gold rings.
 */
export function initStoryJarScene(container) {
    const stage = createStudioStage(container, { cameraZ: 5.4, fov: 36 });
    if (!stage) return null;

    const { scene, camera, renderer, state } = stage;
    const jarGroup = new THREE.Group();
    scene.add(jarGroup);

    // Heavy burgundy-wine glass jar body
    const jarProfile = [
        new THREE.Vector2(0.0, -0.78),
        new THREE.Vector2(0.95, -0.78),
        new THREE.Vector2(1.12, -0.66),
        new THREE.Vector2(1.16, -0.45),
        new THREE.Vector2(1.14, 0.34),
        new THREE.Vector2(1.06, 0.44),
        new THREE.Vector2(0.94, 0.46),
    ];
    const jarGeo = new THREE.LatheGeometry(jarProfile, 64);
    const wineGlassMat = new THREE.MeshPhysicalMaterial({
        color: 0x5c1f2e,
        metalness: 0.08,
        roughness: 0.12,
        clearcoat: 1.0,
        clearcoatRoughness: 0.08,
        transmission: 0.35,
        ior: 1.52,
        thickness: 0.9,
    });
    const jarBody = new THREE.Mesh(jarGeo, wineGlassMat);
    jarGroup.add(jarBody);

    // Gold base trim
    const goldMat = new THREE.MeshPhysicalMaterial({
        color: 0xd9b374,
        metalness: 0.94,
        roughness: 0.22,
        clearcoat: 0.5,
    });
    const bottomTrim = new THREE.Mesh(new THREE.TorusGeometry(1.08, 0.025, 16, 64), goldMat);
    bottomTrim.rotation.x = Math.PI / 2;
    bottomTrim.position.y = -0.64;
    jarGroup.add(bottomTrim);

    // Sculpted gold lid with embossed KADIS emblem on top
    const lidSideMat = goldMat;
    const lidTopMat = new THREE.MeshStandardMaterial({
        map: createLidEmblemTexture(),
        metalness: 0.78,
        roughness: 0.26,
    });
    const lidGeo = new THREE.CylinderGeometry(1.08, 1.1, 0.34, 64);
    const lidMesh = new THREE.Mesh(lidGeo, [lidSideMat, lidTopMat, lidSideMat]);
    lidMesh.position.y = 0.62;
    jarGroup.add(lidMesh);

    // Bevel ring on lid top
    const lidBevel = new THREE.Mesh(new THREE.TorusGeometry(1.07, 0.026, 16, 64), goldMat);
    lidBevel.rotation.x = Math.PI / 2;
    lidBevel.position.y = 0.78;
    jarGroup.add(lidBevel);

    // Counter-rotating orbital gold rings
    const ring1 = new THREE.Mesh(new THREE.TorusGeometry(1.68, 0.012, 16, 96), goldMat);
    ring1.rotation.set(Math.PI * 0.35, 0.25, 0);
    scene.add(ring1);

    const ring2 = new THREE.Mesh(
        new THREE.TorusGeometry(1.98, 0.008, 12, 96),
        new THREE.MeshStandardMaterial({
            color: 0xe8c4c4,
            metalness: 0.75,
            roughness: 0.3,
            transparent: true,
            opacity: 0.6,
        })
    );
    ring2.rotation.set(-Math.PI * 0.28, -0.35, 0.15);
    scene.add(ring2);

    // Tilted presentation angle so user sees both the jar silhouette and embossed lid
    jarGroup.rotation.x = 0.32;

    const animate = () => {
        state.rafId = requestAnimationFrame(animate);
        if (!state.isVisible) return;

        const dt = Math.min(state.clock.getDelta(), 0.05);
        if (!state.isPaused) {
            state.elapsed += dt;
        }
        const t = state.elapsed;

        state.userRotY += (state.targetRotY - state.userRotY) * 0.08;
        state.userRotX += (state.targetRotX - state.userRotX) * 0.08;

        jarGroup.rotation.y = (state.isPaused ? 0 : t * 0.42) + state.userRotY + state.pointerX * 0.25;
        jarGroup.rotation.x = 0.32 + state.userRotX + state.pointerY * 0.15;
        jarGroup.position.y = Math.sin(t * 1.15) * 0.1;

        ring1.rotation.z = t * 0.24;
        ring2.rotation.z = -t * 0.18;

        renderer.render(scene, camera);
    };

    animate();

    return {
        setPaused(paused) {
            state.isPaused = !!paused;
        },
        dispose: stage.dispose,
    };
}

/**
 * Auto-initializes any 3D scene containers present on the current page.
 */
export function initAll3DScenes() {
    const heroContainer = document.getElementById('hero3dStage');
    if (heroContainer) {
        const heroScene = initHeroSerumScene(heroContainer);
        if (heroScene) {
            heroContainer.classList.add('is-3d-ready');
            const toggleBtn = document.getElementById('hero3dMotionToggle');
            if (toggleBtn) {
                const syncLabel = () => {
                    const paused = heroScene.isPaused();
                    toggleBtn.textContent = paused ? 'Возобновить 3D' : 'Пауза 3D';
                    toggleBtn.setAttribute('aria-label', paused ? 'Возобновить вращение 3D-модели' : 'Приостановить вращение 3D-модели');
                };
                syncLabel();
                toggleBtn.addEventListener('click', () => {
                    heroScene.setPaused(!heroScene.isPaused());
                    syncLabel();
                });
            }
        }
    }

    const storyContainer = document.getElementById('story3dStage');
    if (storyContainer) {
        const storyScene = initStoryJarScene(storyContainer);
        if (storyScene) {
            storyContainer.classList.add('is-3d-ready');
        }
    }

    // Product detail optional 3D preview toggle
    const product3dContainer = document.getElementById('product3dStage');
    const productViewBtns = document.querySelectorAll('[data-product-view]');
    let productSceneInstance = null;

    if (product3dContainer && productViewBtns.length > 0) {
        productViewBtns.forEach((btn) => {
            btn.addEventListener('click', () => {
                const mode = btn.getAttribute('data-product-view');
                productViewBtns.forEach((b) => b.classList.toggle('is-active', b === btn));

                const photoWrap = document.getElementById('productPhotoStage');
                if (mode === '3d') {
                    if (photoWrap) photoWrap.style.display = 'none';
                    product3dContainer.style.display = 'flex';
                    if (!productSceneInstance) {
                        const brand = product3dContainer.dataset.brand || 'KADIS';
                        const subtitle = product3dContainer.dataset.subtitle || 'BOTANICAL CARE';
                        const detail = product3dContainer.dataset.detail || 'ORIGINAL FORMULA';
                        productSceneInstance = initHeroSerumScene(product3dContainer, {
                            brand: brand.toUpperCase().slice(0, 14),
                            subtitle: subtitle.toUpperCase().slice(0, 24),
                            detail: detail.toUpperCase().slice(0, 26),
                        });
                        if (productSceneInstance) {
                            product3dContainer.classList.add('is-3d-ready');
                        }
                    }
                } else {
                    product3dContainer.style.display = 'none';
                    if (photoWrap) photoWrap.style.display = 'flex';
                }
            });
        });
    }
}
