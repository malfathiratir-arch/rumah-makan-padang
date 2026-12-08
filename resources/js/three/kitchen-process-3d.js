import * as THREE from 'three';
import { RoomEnvironment } from 'three/examples/jsm/environments/RoomEnvironment.js';

function isProcessWebGLCapable() {
    if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        return false;
    }
    if (navigator.hardwareConcurrency && navigator.hardwareConcurrency < 2) {
        return false;
    }
    try {
        const c = document.createElement('canvas');
        return Boolean(c.getContext('webgl2') || c.getContext('webgl'));
    } catch {
        return false;
    }
}

function clamp01(v) {
    return Math.max(0, Math.min(1, v));
}

function smoothstep(edge0, edge1, x) {
    const t = clamp01((x - edge0) / (edge1 - edge0));
    return t * t * (3 - 2 * t);
}

function createWarmStudio(canvasHost) {
    const renderer = new THREE.WebGLRenderer({ antialias: true, alpha: true, powerPreference: 'high-performance' });
    const w = canvasHost.clientWidth || 560;
    const h = canvasHost.clientHeight || 460;
    renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, 2));
    renderer.setSize(w, h);
    renderer.toneMapping = THREE.ACESFilmicToneMapping;
    renderer.toneMappingExposure = 1.08;
    renderer.shadowMap.enabled = true;
    renderer.shadowMap.type = THREE.PCFSoftShadowMap;

    const scene = new THREE.Scene();
    const pmrem = new THREE.PMREMGenerator(renderer);
    scene.environment = pmrem.fromScene(new RoomEnvironment(), 0.04).texture;
    scene.environmentIntensity = 0.55;

    const camera = new THREE.PerspectiveCamera(34, w / h, 0.1, 40);

    // Pencahayaan terang hangat ala ruang dapur berjendela matahari pagi
    const hemi = new THREE.HemisphereLight(0xfffaf0, 0xe8d9c0, 1.35);
    scene.add(hemi);

    const sun = new THREE.DirectionalLight(0xfff1dc, 2.0);
    sun.position.set(4.5, 8.2, 5.2);
    sun.castShadow = true;
    sun.shadow.mapSize.set(1024, 1024);
    sun.shadow.camera.left = -4.5;
    sun.shadow.camera.right = 4.5;
    sun.shadow.camera.top = 4.5;
    sun.shadow.camera.bottom = -4.5;
    sun.shadow.bias = -0.0006;
    scene.add(sun);

    const fill = new THREE.DirectionalLight(0xf6e6cc, 0.7);
    fill.position.set(-4.5, 4.0, 2.0);
    scene.add(fill);

    // Permukaan lantai studio terang seamless + bayangan kontak lembut (tanpa garis kawat memotong objek)
    const shadowCatcher = new THREE.Mesh(
        new THREE.PlaneGeometry(18, 18),
        new THREE.ShadowMaterial({ opacity: 0.14 })
    );
    shadowCatcher.rotation.x = -Math.PI / 2;
    shadowCatcher.position.y = 0.002;
    shadowCatcher.receiveShadow = true;
    scene.add(shadowCatcher);

    return { renderer, scene, camera, pmrem };
}

function bindStepIndicator(wrapper, stepCount, progress) {
    const activeIndex = Math.min(stepCount - 1, Math.floor(progress * stepCount));
    const steps = wrapper.querySelectorAll('[data-process-step]');
    steps.forEach((el, idx) => {
        const isActive = idx === activeIndex;
        const isPassed = idx < activeIndex;
        el.dataset.active = isActive ? 'true' : 'false';
        el.classList.toggle('border-champagne', isActive);
        el.classList.toggle('bg-white', isActive);
        el.classList.toggle('shadow-[0_10px_28px_-16px_rgba(43,33,24,0.16)]', isActive);
        el.classList.toggle('border-transparent', !isActive);
        el.classList.toggle('opacity-55', !isActive && !isPassed);
        el.classList.toggle('opacity-80', isPassed);
    });

    const bar = wrapper.querySelector('[data-process-progress]');
    if (bar) {
        bar.style.width = `${Math.round(clamp01(progress) * 100)}%`;
    }
}

async function attachScrollControl(wrapper, state, stepCount) {
    // Izinkan juga klik manual pada tiap tahapan di samping
    wrapper.querySelectorAll('[data-process-step]').forEach((btn, idx) => {
        btn.addEventListener('click', () => {
            state.manualOverrideUntil = performance.now() + 2600;
            state.targetProgress = (idx + 0.5) / stepCount;
        });
    });

    try {
        const [{ default: gsap }, { ScrollTrigger }] = await Promise.all([
            import('gsap'),
            import('gsap/ScrollTrigger'),
        ]);
        gsap.registerPlugin(ScrollTrigger);

        return ScrollTrigger.create({
            trigger: wrapper,
            start: 'top 70%',
            end: 'bottom 35%',
            scrub: 0.9,
            onUpdate: (self) => {
                if (performance.now() > state.manualOverrideUntil) {
                    state.targetProgress = self.progress;
                }
            },
        });
    } catch {
        return null;
    }
}

/* =====================================================================
   PROSES 01 — MEMASAK RENDANG (5 TAHAPAN SCROLL-DRIVEN STYLIZED 3D)
===================================================================== */
export async function mountRendangProcess3D(wrapper) {
    const canvasHost = wrapper.querySelector('[data-process-canvas]');
    const fallbackEl = wrapper.querySelector('[data-process-fallback]');
    if (!canvasHost || !isProcessWebGLCapable()) return;

    let studio;
    try {
        studio = createWarmStudio(canvasHost);
    } catch {
        return;
    }

    const { renderer, scene, camera, pmrem } = studio;
    camera.position.set(0.15, 4.95, 7.65);
    camera.lookAt(0, 0.65, 0.1);

    // Tatakan marmer tipis khusus di bawah kuali
    const plinth = new THREE.Mesh(
        new THREE.CylinderGeometry(2.05, 2.12, 0.12, 64),
        new THREE.MeshStandardMaterial({ color: 0xebe1d2, roughness: 0.72, metalness: 0.02 })
    );
    plinth.position.y = -0.06;
    plinth.receiveShadow = true;
    scene.add(plinth);

    // 1. Kuali Tembaga Hangat (Tengah)
    const kualiPoints = [
        new THREE.Vector2(0.0, 0.05),
        new THREE.Vector2(0.75, 0.07),
        new THREE.Vector2(1.38, 0.42),
        new THREE.Vector2(1.68, 0.92),
        new THREE.Vector2(1.74, 0.96),
        new THREE.Vector2(1.62, 0.96),
        new THREE.Vector2(1.3, 0.48),
        new THREE.Vector2(0.7, 0.14),
        new THREE.Vector2(0.0, 0.12),
    ];
    const copperMat = new THREE.MeshStandardMaterial({
        color: 0xb97648,
        metalness: 0.58,
        roughness: 0.36,
    });
    const kuali = new THREE.Mesh(new THREE.LatheGeometry(kualiPoints, 56), copperMat);
    kuali.castShadow = true;
    kuali.receiveShadow = true;
    scene.add(kuali);

    // Pegangan Kuali
    const handleGeo = new THREE.TorusGeometry(0.24, 0.04, 12, 24, Math.PI);
    const handleL = new THREE.Mesh(handleGeo, copperMat);
    handleL.position.set(-1.72, 0.88, 0);
    handleL.rotation.z = Math.PI * 0.42;
    const handleR = new THREE.Mesh(handleGeo, copperMat);
    handleR.position.set(1.72, 0.88, 0);
    handleR.rotation.z = -Math.PI * 0.42;
    scene.add(handleL, handleR);

    // 2. Permukaan Kuah Santan -> Kalio -> Rendang Hitam
    const sauceColorSantan = new THREE.Color(0xf6ebd4);
    const sauceColorKunyit = new THREE.Color(0xe6b852);
    const sauceColorKalio = new THREE.Color(0xb86b24);
    const sauceColorRendang = new THREE.Color(0x411c0d);

    const sauceMat = new THREE.MeshPhysicalMaterial({
        color: sauceColorSantan.clone(),
        roughness: 0.28,
        metalness: 0.02,
        clearcoat: 0.65,
        clearcoatRoughness: 0.22,
    });
    const sauceSurface = new THREE.Mesh(new THREE.CylinderGeometry(1.42, 1.15, 0.08, 48), sauceMat);
    sauceSurface.position.y = 0.25;
    sauceSurface.scale.set(0.01, 1, 0.01);
    sauceSurface.receiveShadow = true;
    scene.add(sauceSurface);

    // 3. Cobek Batu & Rempah Segar (Tahap 1 — Kiri Depan)
    const mortarGroup = new THREE.Group();
    mortarGroup.position.set(-2.15, 0, 1.05);
    const stoneMat = new THREE.MeshStandardMaterial({ color: 0x7a7168, roughness: 0.88 });
    const mortarBase = new THREE.Mesh(new THREE.CylinderGeometry(0.68, 0.56, 0.24, 32), stoneMat);
    mortarBase.position.y = 0.12;
    mortarBase.castShadow = true;
    mortarGroup.add(mortarBase);

    const spicePaste = new THREE.Mesh(
        new THREE.CylinderGeometry(0.45, 0.45, 0.06, 24),
        new THREE.MeshStandardMaterial({ color: 0xc95b22, roughness: 0.65 })
    );
    spicePaste.position.y = 0.24;
    mortarGroup.add(spicePaste);

    const pestle = new THREE.Mesh(new THREE.CapsuleGeometry(0.09, 0.46, 8, 16), stoneMat);
    pestle.position.set(0.08, 0.42, 0.05);
    pestle.rotation.set(0.55, 0.2, -0.45);
    pestle.castShadow = true;
    mortarGroup.add(pestle);

    // Rempah-rempah stylized (cabai merah, kunyit, serai)
    const chiliMat = new THREE.MeshStandardMaterial({ color: 0xa62621, roughness: 0.4 });
    const turmericMat = new THREE.MeshStandardMaterial({ color: 0xd99b26, roughness: 0.65 });
    const lemongrassMat = new THREE.MeshStandardMaterial({ color: 0x8ea962, roughness: 0.65 });
    const chili1 = new THREE.Mesh(new THREE.CapsuleGeometry(0.05, 0.34, 6, 12), chiliMat);
    chili1.position.set(-0.22, 0.28, 0.22);
    chili1.rotation.set(Math.PI / 2, 0, 0.5);
    const turmeric = new THREE.Mesh(new THREE.CapsuleGeometry(0.065, 0.24, 6, 12), turmericMat);
    turmeric.position.set(0.24, 0.28, 0.24);
    turmeric.rotation.set(Math.PI / 2, 0, -0.6);
    const serai = new THREE.Mesh(new THREE.CylinderGeometry(0.035, 0.045, 0.65, 10), lemongrassMat);
    serai.position.set(-0.35, 0.28, -0.2);
    serai.rotation.set(Math.PI / 2, 0, -0.4);
    mortarGroup.add(chili1, turmeric, serai);
    scene.add(mortarGroup);

    // 4. Teko Keramik Santan + Aliran Santan (Tahap 2 — Kanan Atas)
    const pitcherGroup = new THREE.Group();
    pitcherGroup.position.set(2.25, 1.55, 0.15);
    const pitcherPoints = [
        new THREE.Vector2(0.0, 0.0),
        new THREE.Vector2(0.36, 0.0),
        new THREE.Vector2(0.45, 0.32),
        new THREE.Vector2(0.34, 0.72),
        new THREE.Vector2(0.38, 0.92),
        new THREE.Vector2(0.32, 0.92),
    ];
    const ceramicMat = new THREE.MeshStandardMaterial({ color: 0xf7f1e6, roughness: 0.45 });
    const pitcherMesh = new THREE.Mesh(new THREE.LatheGeometry(pitcherPoints, 32), ceramicMat);
    pitcherMesh.castShadow = true;
    const pitcherHandle = new THREE.Mesh(new THREE.TorusGeometry(0.22, 0.035, 10, 20, Math.PI), ceramicMat);
    pitcherHandle.position.set(0.38, 0.52, 0);
    pitcherHandle.rotation.z = -Math.PI / 2;
    pitcherGroup.add(pitcherMesh, pitcherHandle);
    scene.add(pitcherGroup);

    const streamCurve = new THREE.QuadraticBezierCurve3(
        new THREE.Vector3(1.55, 1.82, 0.12),
        new THREE.Vector3(0.75, 1.55, 0.06),
        new THREE.Vector3(0.25, 0.62, 0.02)
    );
    const milkStream = new THREE.Mesh(
        new THREE.TubeGeometry(streamCurve, 24, 0.055, 12, false),
        new THREE.MeshPhysicalMaterial({
            color: 0xfffaf0,
            roughness: 0.22,
            clearcoat: 0.8,
            transparent: true,
            opacity: 0,
        })
    );
    scene.add(milkStream);

    // 5. Potongan Daging Rendang + Sendok Kayu Mengaduk (Tahap 3–5)
    const meatGroup = new THREE.Group();
    const meatRawColor = new THREE.Color(0x9b4f34);
    const meatBraisedColor = new THREE.Color(0x6e3118);
    const meatDoneColor = new THREE.Color(0x3a180b);
    const meatMat = new THREE.MeshPhysicalMaterial({
        color: meatRawColor.clone(),
        roughness: 0.68,
        clearcoat: 0.2,
    });

    const meatSpecs = [
        { r: 0.58, a: 0.2, s: [1.15, 0.68, 0.9] },
        { r: 0.62, a: 1.5, s: [0.95, 0.65, 0.86] },
        { r: 0.55, a: 2.7, s: [1.08, 0.62, 0.88] },
        { r: 0.6, a: 3.9, s: [0.9, 0.64, 0.82] },
        { r: 0.18, a: 5.1, s: [1.05, 0.66, 0.92] },
    ];
    meatSpecs.forEach((m) => {
        const chunk = new THREE.Mesh(new THREE.DodecahedronGeometry(0.28, 2), meatMat);
        chunk.position.set(Math.cos(m.a) * m.r, 0.45, Math.sin(m.a) * m.r);
        chunk.scale.set(...m.s);
        chunk.castShadow = true;
        meatGroup.add(chunk);
    });
    meatGroup.scale.setScalar(0.01);
    scene.add(meatGroup);

    // Sendok Kayu Kapau
    const spoonGroup = new THREE.Group();
    const woodMat = new THREE.MeshStandardMaterial({ color: 0x9b6b3e, roughness: 0.62 });
    const spoonStick = new THREE.Mesh(new THREE.CylinderGeometry(0.04, 0.05, 2.25, 14), woodMat);
    spoonStick.position.y = 1.1;
    const spoonPaddle = new THREE.Mesh(new THREE.SphereGeometry(0.22, 16, 12), woodMat);
    spoonPaddle.scale.set(1.0, 0.35, 1.45);
    spoonPaddle.position.y = 0.08;
    spoonGroup.add(spoonStick, spoonPaddle);
    spoonGroup.position.set(0.35, 0.48, 0);
    spoonGroup.rotation.z = -0.45;
    spoonGroup.visible = false;
    scene.add(spoonGroup);

    // 6. Partikel Uap Lembut Hangat (Tahap 4)
    const steamGroup = new THREE.Group();
    const steamMat = new THREE.MeshBasicMaterial({
        color: 0xfffaf2,
        transparent: true,
        opacity: 0,
        depthWrite: false,
    });
    const steamPuffs = [];
    for (let i = 0; i < 12; i++) {
        const puff = new THREE.Mesh(new THREE.SphereGeometry(0.16 + (i % 3) * 0.05, 14, 12), steamMat.clone());
        steamGroup.add(puff);
        steamPuffs.push({
            mesh: puff,
            angle: (i / 12) * Math.PI * 2,
            radius: 0.2 + (i % 4) * 0.22,
            phase: i / 12,
        });
    }
    scene.add(steamGroup);

    // Mount canvas, sembunyikan fallback
    canvasHost.innerHTML = '';
    canvasHost.appendChild(renderer.domElement);
    renderer.domElement.className = 'w-full h-full block';
    if (fallbackEl) fallbackEl.classList.add('hidden');

    const state = { progress: 0.05, targetProgress: 0.05, manualOverrideUntil: 0 };
    const st = await attachScrollControl(wrapper, state, 5);

    let isVisible = true;
    const visObs = new IntersectionObserver((e) => {
        isVisible = e[0]?.isIntersecting ?? true;
    }, { threshold: 0.02 });
    visObs.observe(wrapper);

    const resizeObs = new ResizeObserver(() => {
        const w = canvasHost.clientWidth;
        const h = canvasHost.clientHeight;
        if (w > 0 && h > 0) {
            camera.aspect = w / h;
            camera.updateProjectionMatrix();
            renderer.setSize(w, h);
        }
    });
    resizeObs.observe(canvasHost);

    const clock = new THREE.Clock();
    let rafId = null;

    const tick = () => {
        rafId = requestAnimationFrame(tick);
        if (!isVisible) return;

        const t = clock.getElapsedTime();
        state.progress += (state.targetProgress - state.progress) * 0.08;
        const p = clamp01(state.progress);

        bindStepIndicator(wrapper, 5, p);

        // Tahap 1 (0.00 - 0.24): Rempah digiling di cobek
        const grindWeight = 1 - smoothstep(0.22, 0.34, p);
        pestle.position.x = 0.06 + Math.cos(t * 5.2) * 0.14 * grindWeight;
        pestle.position.z = 0.04 + Math.sin(t * 5.2) * 0.12 * grindWeight;
        mortarGroup.position.y = grindWeight > 0.05 ? 0 : -0.04;

        // Tahap 2 (0.18 - 0.44): Teko miring menuang santan ke kuali
        const pourIn = smoothstep(0.16, 0.28, p);
        const pourOut = 1 - smoothstep(0.38, 0.48, p);
        const pourActive = pourIn * pourOut;
        pitcherGroup.position.x = THREE.MathUtils.lerp(2.45, 1.85, pourActive);
        pitcherGroup.position.y = THREE.MathUtils.lerp(0.05, 1.65, pourActive);
        pitcherGroup.rotation.z = THREE.MathUtils.lerp(0, 0.92, pourActive);
        milkStream.material.opacity = pourActive * 0.88;

        // Permukaan kuah muncul & berubah warna bertahap
        const sauceAppear = smoothstep(0.2, 0.38, p);
        const sauceHeight = THREE.MathUtils.lerp(0.24, 0.72, sauceAppear) - smoothstep(0.62, 0.98, p) * 0.28;
        sauceSurface.position.y = sauceHeight;
        const sauceScale = Math.max(0.01, sauceAppear * (1 - smoothstep(0.7, 1.0, p) * 0.14));
        sauceSurface.scale.set(sauceScale, 1, sauceScale);

        if (p < 0.45) {
            sauceMat.color.copy(sauceColorSantan).lerp(sauceColorKunyit, smoothstep(0.26, 0.45, p));
        } else if (p < 0.72) {
            sauceMat.color.copy(sauceColorKunyit).lerp(sauceColorKalio, smoothstep(0.45, 0.72, p));
        } else {
            sauceMat.color.copy(sauceColorKalio).lerp(sauceColorRendang, smoothstep(0.72, 0.96, p));
        }

        // Tahap 3 (0.38 - 0.75): Daging masuk & diaduk perlahan
        const meatAppear = smoothstep(0.36, 0.5, p);
        meatGroup.scale.setScalar(Math.max(0.01, meatAppear));
        meatGroup.position.y = THREE.MathUtils.lerp(0.75, 0.12, meatAppear) - smoothstep(0.65, 1.0, p) * 0.1;

        const stirWeight = smoothstep(0.42, 0.52, p) * (1 - smoothstep(0.84, 0.95, p));
        spoonGroup.visible = stirWeight > 0.04;
        const stirAngle = p * Math.PI * 5 + t * 0.75;
        meatGroup.rotation.y = stirAngle * 0.35;
        spoonGroup.position.x = Math.cos(stirAngle) * 0.52;
        spoonGroup.position.z = Math.sin(stirAngle) * 0.42;
        spoonGroup.position.y = 0.52 + (1 - stirWeight) * 0.6;
        spoonGroup.rotation.z = -0.35 - Math.cos(stirAngle) * 0.15;

        // Warna daging matang menghitam berminyak di Tahap 5
        if (p < 0.7) {
            meatMat.color.copy(meatRawColor).lerp(meatBraisedColor, smoothstep(0.42, 0.7, p));
            meatMat.roughness = 0.62;
            meatMat.clearcoat = 0.25;
        } else {
            const darkT = smoothstep(0.7, 0.96, p);
            meatMat.color.copy(meatBraisedColor).lerp(meatDoneColor, darkT);
            meatMat.roughness = THREE.MathUtils.lerp(0.62, 0.32, darkT);
            meatMat.clearcoat = THREE.MathUtils.lerp(0.25, 0.72, darkT);
        }

        // Tahap 4 (0.58 - 0.88): Uap hangat mengepul
        const steamWeight = smoothstep(0.56, 0.68, p) * (1 - smoothstep(0.88, 0.98, p));
        steamPuffs.forEach((sp) => {
            const cycle = (t * 0.32 + sp.phase) % 1;
            sp.mesh.position.set(
                Math.cos(sp.angle + cycle * 1.4) * sp.radius,
                0.85 + cycle * 1.65,
                Math.sin(sp.angle + cycle * 1.4) * sp.radius
            );
            const scale = 0.55 + cycle * 1.2;
            sp.mesh.scale.setScalar(scale);
            sp.mesh.material.opacity = steamWeight * Math.sin(cycle * Math.PI) * 0.36;
        });

        // Kamera bergeser lembut mengikuti cerita tahapan — seluruh kuali, cobek, dan teko tetap utuh di frame
        camera.position.x = THREE.MathUtils.lerp(-0.4, 0.35, p);
        camera.position.y = THREE.MathUtils.lerp(4.95, 4.45, p);
        camera.position.z = THREE.MathUtils.lerp(7.65, 7.25, p);
        camera.lookAt(0, 0.62, 0.08);

        renderer.render(scene, camera);
    };
    tick();

    window.addEventListener('beforeunload', () => {
        if (rafId) cancelAnimationFrame(rafId);
        st?.kill();
        visObs.disconnect();
        resizeObs.disconnect();
        pmrem.dispose();
        renderer.dispose();
    }, { once: true });
}

/* =====================================================================
   PROSES 02 — MERACIK TEH TALUA / ES JERUK (4 TAHAPAN SCROLL-DRIVEN 3D)
===================================================================== */
export async function mountBeverageProcess3D(wrapper) {
    const canvasHost = wrapper.querySelector('[data-process-canvas]');
    const fallbackEl = wrapper.querySelector('[data-process-fallback]');
    if (!canvasHost || !isProcessWebGLCapable()) return;

    let studio;
    try {
        studio = createWarmStudio(canvasHost);
    } catch {
        return;
    }

    const { renderer, scene, camera, pmrem } = studio;
    camera.position.set(0.45, 2.85, 6.9);
    camera.lookAt(0.35, 1.28, 0);

    // Tatakan kayu jati hangat
    const coaster = new THREE.Mesh(
        new THREE.CylinderGeometry(1.18, 1.24, 0.12, 48),
        new THREE.MeshStandardMaterial({ color: 0xb99162, roughness: 0.62 })
    );
    coaster.position.y = 0.06;
    coaster.castShadow = true;
    coaster.receiveShadow = true;
    scene.add(coaster);

    // 1. Gelas Kaca Tinggi Transparan
    const glassOuter = new THREE.Mesh(
        new THREE.CylinderGeometry(0.84, 0.66, 2.35, 40, 1, true),
        new THREE.MeshPhysicalMaterial({
            color: 0xffffff,
            roughness: 0.06,
            metalness: 0.05,
            transparent: true,
            opacity: 0.32,
            clearcoat: 1.0,
            side: THREE.DoubleSide,
            depthWrite: false,
        })
    );
    glassOuter.position.y = 1.32;
    scene.add(glassOuter);

    const glassBottom = new THREE.Mesh(
        new THREE.CylinderGeometry(0.66, 0.66, 0.14, 36),
        new THREE.MeshPhysicalMaterial({
            color: 0xf7f2ea,
            roughness: 0.1,
            transparent: true,
            opacity: 0.55,
        })
    );
    glassBottom.position.y = 0.19;
    scene.add(glassBottom);

    const glassRim = new THREE.Mesh(
        new THREE.TorusGeometry(0.84, 0.022, 12, 48),
        new THREE.MeshPhysicalMaterial({ color: 0xffffff, roughness: 0.1, transparent: true, opacity: 0.65 })
    );
    glassRim.rotation.x = Math.PI / 2;
    glassRim.position.y = 2.49;
    scene.add(glassRim);

    // 2. Lapisan Kuning Telur & Busa Krem (Tahap 1 & 2)
    const foamMat = new THREE.MeshStandardMaterial({
        color: 0xf3dca0,
        roughness: 0.72,
    });
    const foamBody = new THREE.Mesh(new THREE.CylinderGeometry(0.75, 0.66, 0.68, 36), foamMat);
    foamBody.position.y = 0.58;
    foamBody.scale.set(1, 0.01, 1);
    scene.add(foamBody);

    // Pengocok bambu / whisk halus (Tahap 2)
    const whiskGroup = new THREE.Group();
    const whiskMat = new THREE.MeshStandardMaterial({ color: 0xba9563, roughness: 0.5 });
    const whiskStem = new THREE.Mesh(new THREE.CylinderGeometry(0.032, 0.032, 1.8, 12), whiskMat);
    whiskStem.position.y = 1.1;
    whiskGroup.add(whiskStem);
    for (let i = 0; i < 4; i++) {
        const loop = new THREE.Mesh(new THREE.TorusGeometry(0.24, 0.015, 8, 20), whiskMat);
        loop.position.y = 0.22;
        loop.rotation.y = (i / 4) * Math.PI;
        whiskGroup.add(loop);
    }
    whiskGroup.position.set(0, 1.15, 0);
    whiskGroup.visible = false;
    scene.add(whiskGroup);

    // 3. Lapisan Seduhan Teh Amber Pekat + Teko Teh (Tahap 3)
    const teaLiquid = new THREE.Mesh(
        new THREE.CylinderGeometry(0.72, 0.62, 1.25, 36),
        new THREE.MeshPhysicalMaterial({
            color: 0x8a3a14,
            roughness: 0.12,
            clearcoat: 0.85,
            transparent: true,
            opacity: 0.92,
        })
    );
    teaLiquid.position.y = 0.28;
    teaLiquid.scale.set(1, 0.01, 1);
    scene.add(teaLiquid);

    // Teko teh keramik
    const teaPotGroup = new THREE.Group();
    const potMat = new THREE.MeshStandardMaterial({ color: 0xe9dfd0, roughness: 0.42 });
    const potBody = new THREE.Mesh(new THREE.SphereGeometry(0.54, 24, 20), potMat);
    potBody.scale.set(1.05, 0.86, 1.05);
    const potSpout = new THREE.Mesh(new THREE.CylinderGeometry(0.06, 0.12, 0.62, 14), potMat);
    potSpout.position.set(-0.56, 0.12, 0);
    potSpout.rotation.z = 1.05;
    teaPotGroup.add(potBody, potSpout);
    teaPotGroup.position.set(2.2, 2.35, 0);
    scene.add(teaPotGroup);

    const teaStreamCurve = new THREE.QuadraticBezierCurve3(
        new THREE.Vector3(1.18, 2.55, 0),
        new THREE.Vector3(0.45, 2.42, 0),
        new THREE.Vector3(0.06, 1.45, 0)
    );
    const teaStream = new THREE.Mesh(
        new THREE.TubeGeometry(teaStreamCurve, 22, 0.042, 10, false),
        new THREE.MeshPhysicalMaterial({ color: 0x8b3b15, roughness: 0.15, transparent: true, opacity: 0 })
    );
    scene.add(teaStream);

    // 4. Kubus Es Bening & Irisan Jeruk Nipis (Tahap 4)
    const iceMat = new THREE.MeshPhysicalMaterial({
        color: 0xf4f9fc,
        roughness: 0.08,
        metalness: 0.02,
        transparent: true,
        opacity: 0.78,
        clearcoat: 1.0,
    });
    const iceCubes = [
        { target: [-0.24, 1.82, 0.12], rot: [0.3, 0.5, 0.2], delay: 0.0 },
        { target: [0.22, 1.78, -0.14], rot: [-0.25, 1.1, 0.35], delay: 0.04 },
        { target: [0.02, 1.94, 0.18], rot: [0.4, -0.4, 0.28], delay: 0.08 },
    ].map((cfg) => {
        const mesh = new THREE.Mesh(new THREE.BoxGeometry(0.32, 0.32, 0.32), iceMat);
        mesh.position.set(cfg.target[0], 4.2, cfg.target[2]);
        mesh.rotation.set(...cfg.rot);
        mesh.visible = false;
        scene.add(mesh);
        return { mesh, ...cfg };
    });

    // Irisan Jeruk Nipis di tepi gelas
    const limeGroup = new THREE.Group();
    const limeRind = new THREE.Mesh(
        new THREE.CylinderGeometry(0.38, 0.38, 0.08, 28),
        new THREE.MeshStandardMaterial({ color: 0x4b7f2c, roughness: 0.55 })
    );
    const limeFlesh = new THREE.Mesh(
        new THREE.CylinderGeometry(0.32, 0.32, 0.09, 28),
        new THREE.MeshStandardMaterial({ color: 0xcbe38d, roughness: 0.35 })
    );
    limeGroup.add(limeRind, limeFlesh);
    limeGroup.rotation.set(Math.PI / 2, 0, -0.35);
    limeGroup.position.set(0.84, 3.6, 0);
    limeGroup.visible = false;
    scene.add(limeGroup);

    // Mount canvas
    canvasHost.innerHTML = '';
    canvasHost.appendChild(renderer.domElement);
    renderer.domElement.className = 'w-full h-full block';
    if (fallbackEl) fallbackEl.classList.add('hidden');

    const state = { progress: 0.08, targetProgress: 0.08, manualOverrideUntil: 0 };
    const st = await attachScrollControl(wrapper, state, 4);

    let isVisible = true;
    const visObs = new IntersectionObserver((e) => {
        isVisible = e[0]?.isIntersecting ?? true;
    }, { threshold: 0.02 });
    visObs.observe(wrapper);

    const resizeObs = new ResizeObserver(() => {
        const w = canvasHost.clientWidth;
        const h = canvasHost.clientHeight;
        if (w > 0 && h > 0) {
            camera.aspect = w / h;
            camera.updateProjectionMatrix();
            renderer.setSize(w, h);
        }
    });
    resizeObs.observe(canvasHost);

    const clock = new THREE.Clock();
    let rafId = null;

    const tick = () => {
        rafId = requestAnimationFrame(tick);
        if (!isVisible) return;

        const t = clock.getElapsedTime();
        state.progress += (state.targetProgress - state.progress) * 0.08;
        const p = clamp01(state.progress);

        bindStepIndicator(wrapper, 4, p);

        // Tahap 1-2: Kuning telur dikocok berbuih lembut
        const eggFill = smoothstep(0.05, 0.25, p);
        const whipWeight = smoothstep(0.2, 0.3, p) * (1 - smoothstep(0.46, 0.56, p));
        whiskGroup.visible = whipWeight > 0.04;
        whiskGroup.rotation.y = t * 11;
        whiskGroup.position.y = 0.55 + (1 - whipWeight) * 1.4;

        // Tahap 3: Seduhan teh dituang, mendorong busa naik ke atas!
        const teaPourIn = smoothstep(0.46, 0.56, p);
        const teaPourOut = 1 - smoothstep(0.72, 0.82, p);
        const teaPourActive = teaPourIn * teaPourOut;

        teaPotGroup.position.x = THREE.MathUtils.lerp(2.45, 1.55, teaPourActive);
        teaPotGroup.position.y = THREE.MathUtils.lerp(0.62, 2.55, teaPourActive);
        teaPotGroup.rotation.z = THREE.MathUtils.lerp(0, 0.58, teaPourActive);
        teaStream.material.opacity = teaPourActive * 0.86;

        const teaLevel = smoothstep(0.5, 0.78, p);
        teaLiquid.scale.y = Math.max(0.01, teaLevel);
        teaLiquid.position.y = 0.26 + (teaLevel * 1.25) / 2;

        // Busa naik di atas teh menciptakan dua lapis elegan
        const foamGrowth = eggFill * (0.55 + smoothstep(0.24, 0.48, p) * 0.5);
        foamBody.scale.y = Math.max(0.01, foamGrowth);
        foamBody.position.y = 0.26 + teaLevel * 1.22 + (foamGrowth * 0.68) / 2;

        // Tahap 4: Es jatuh lembut & irisan jeruk nipis mendarat di tepi gelas
        iceCubes.forEach((ic) => {
            const drop = smoothstep(0.74 + ic.delay, 0.9 + ic.delay, p);
            ic.mesh.visible = drop > 0.02;
            const bounce = drop > 0.85 ? Math.sin((drop - 0.85) * Math.PI * 6) * 0.04 : 0;
            ic.mesh.position.y = THREE.MathUtils.lerp(3.8, ic.target[1], drop) + bounce + Math.sin(t * 2 + ic.delay * 20) * 0.015;
        });

        const limeDrop = smoothstep(0.84, 0.98, p);
        limeGroup.visible = limeDrop > 0.05;
        limeGroup.position.y = THREE.MathUtils.lerp(3.5, 2.48, limeDrop);

        camera.position.x = 0.35 + Math.sin(p * Math.PI * 0.5) * 0.45;
        camera.lookAt(0.3, 1.28, 0);

        renderer.render(scene, camera);
    };
    tick();

    window.addEventListener('beforeunload', () => {
        if (rafId) cancelAnimationFrame(rafId);
        st?.kill();
        visObs.disconnect();
        resizeObs.disconnect();
        pmrem.dispose();
        renderer.dispose();
    }, { once: true });
}
