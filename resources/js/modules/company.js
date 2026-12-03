/**
 * Company Profile Page (/company):
 * - Single Responsive 3D Logo Engine (Handphone, Tablet, Laptop/Desktop)
 * - Smooth Stat Counter Animation
 */

// 4K. Company Profile Single 3D Logo Responsive (Handphone, Tablet, Laptop/Desktop)
export function initCompanyProfile3D() {
    const stageRoot = document.getElementById('company-profile-stage');
    const heroSection = document.getElementById('company-hero');
    const storySection = document.getElementById('company-3d-story');
    if (!stageRoot || !heroSection || !storySection) return;

    const bounds = document.getElementById('emm-3d-desktop-bounds');
    const mover = document.getElementById('emm-3d-desktop-mover');
    const fx = document.getElementById('emm-3d-desktop-fx');
    const coin = document.getElementById('emm-3d-desktop-coin');
    const shadow = document.getElementById('emm-3d-desktop-shadow');
    if (!bounds || !mover || !fx || !coin) return;

    const anchorStart = document.getElementById('emm-anchor-start');
    const anchorMetrics = document.getElementById('emm-anchor-metrics');
    const anchorCoreValues = document.getElementById('emm-anchor-core-values');
    const metricsSection = document.getElementById('company-metrics');
    const gallerySection = document.getElementById('company-gallery');
    const coreValuesSection = document.getElementById('company-core-values');
    const partnersSection = document.getElementById('company-partners');
    const chapters = Array.from(storySection.querySelectorAll('[data-emm-chapter]'));
    const textBlocks = Array.from(stageRoot.querySelectorAll('[data-emm-text-block]'));
    if (!chapters.length) return;

    const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const clamp = (v, min, max) => Math.min(max, Math.max(min, v));
    const easeInOutSine = (t) => -(Math.cos(Math.PI * t) - 1) / 2;
    const isWideLayout = () => window.innerWidth >= 768; // Tablet (md) + Laptop (lg) + Desktop (xl)

    // State animasi tunggal (hero continuous spin -> scroll story -> tajam di atas metrik)
    let targetHeroBlend = 1;
    let currentHeroBlend = 1;
    let targetSide = 0; // -1 = Kiri, 0 = Tengah, +1 = Kanan
    let currentSide = 0;
    let targetScrollRotY = 180;
    let currentScrollRotY = 180;
    let targetOffsetY = 0;
    let currentOffsetY = 0;
    let currentOverlap = 0;

    let idleSpinDeg = 0;
    let lastFrameTs = performance.now();
    let initialized = false;
    let rafId = null;

    const computeTextOverlap = (moverEl, wide) => {
        if (!moverEl || !textBlocks.length) return 0;
        const lr = moverEl.getBoundingClientRect();
        const logoArea = Math.max(1, lr.width * lr.height);
        // Di handphone pakai pad negatif (-14px) agar saat logo di ruang putih kosong
        // (antara paragraf 3 & card Since 1982) tampil tajam 100%,
        // namun begitu menyentuh paragraf ATAU card Since 1982/16,000/30,000 langsung blur lagi di belakangnya.
        const pad = wide ? 4 : -14;
        let maxRatio = 0;

        for (let i = 0; i < textBlocks.length; i++) {
            const tr = textBlocks[i].getBoundingClientRect();
            const ox = Math.max(0, Math.min(lr.right + pad, tr.right) - Math.max(lr.left - pad, tr.left));
            const oy = Math.max(0, Math.min(lr.bottom + pad, tr.bottom) - Math.max(lr.top - pad, tr.top));
            if (ox > 0 && oy > 0) {
                const ratio = clamp((ox * oy) / (logoArea * 0.16), 0, 1);
                if (ratio > maxRatio) maxRatio = ratio;
            }
        }

        return maxRatio;
    };

    const docCenterY = (el) => {
        const rect = el.getBoundingClientRect();
        return rect.top + window.scrollY + rect.height * 0.5;
    };

    const computeHeroOffsetY = () => {
        const heroRect = heroSection.getBoundingClientRect();
        const boundsRect = bounds.getBoundingClientRect();
        return heroRect.top + heroRect.height * 0.5 - (boundsRect.top + boundsRect.height * 0.5);
    };

    const computeKeyframes = () => {
        const wide = isWideLayout();
        const vh = window.innerHeight || 800;
        const heroRect = heroSection.getBoundingClientRect();
        const heroBottom = heroRect.bottom + window.scrollY;
        const maxScrollY = Math.max(0, document.documentElement.scrollHeight - vh);
        const probeOffset = wide ? vh * 0.54 : vh * 0.5;
        const maxReachableProbeY = maxScrollY + probeOffset;

        // Titik 0: Logo turun tepat di bawah Hero di TENGAH (sisi Belakang = 180Â°)
        const y0 = anchorStart ? docCenterY(anchorStart) : heroBottom + 24;

        const keyframes = [
            { y: y0, side: 0, rotY: 180, offsetY: 0 },
        ];

        let prevY = y0;
        chapters.forEach((ch, idx) => {
            const cy = docCenterY(ch);
            // Handphone (< md): logo tetap di TENGAH belakang teks sambil berputar;
            // Tablet/Laptop (>= md): logo zig-zag Kiri <-> Kanan
            const logoSide = wide ? (ch.dataset.emmLogoSide === 'right' ? 1 : -1) : 0;

            if (idx > 0) {
                const midY = (prevY + cy) * 0.5;
                const midRotY = 180 + idx * 360; // 540Â°, 900Â°
                keyframes.push({ y: midY, side: 0, rotY: midRotY, offsetY: 0 });
            }

            const chapterRotY = 360 + idx * 360; // 360Â°, 720Â°, 1080Â°
            keyframes.push({ y: cy, side: logoSide, rotY: chapterRotY, offsetY: 0 });
            prevY = cy;
        });

        // Titik metrik: Setelah Company Profile selesai, logo berada di ATAS TENGAH (sisi Depan, tajam tanpa blur)
        let lastRotY = 360 + (chapters.length - 1) * 360;
        if (metricsSection) {
            const rawMetricsY = anchorMetrics
                ? docCenterY(anchorMetrics) + (wide ? 70 : 0)
                : docCenterY(metricsSection) - 40;
            const metricsY = Math.max(prevY + 90, Math.min(rawMetricsY, maxReachableProbeY - 30));
            lastRotY = 360 + chapters.length * 360; // 1440Â° (Depan)
            const finalLiftY = wide
                ? -Math.min(130, vh * (window.innerWidth >= 1024 ? 0.16 : 0.14))
                : -Math.min(48, vh * 0.055);
            keyframes.push({ y: metricsY, side: 0, rotY: lastRotY, offsetY: finalLiftY });
            prevY = metricsY;
        }

        // Titik galeri: Logo tetap di tengah di belakang galeri (z-20 < z-30) sambil terus berputar 360Â° & blur
        if (gallerySection) {
            const rawGalleryY = docCenterY(gallerySection);
            const galleryY = Math.max(prevY + 120, Math.min(rawGalleryY, maxReachableProbeY - 20));
            lastRotY += 360;
            keyframes.push({ y: galleryY, side: 0, rotY: lastRotY, offsetY: 0 });
            prevY = galleryY;
        }

        // Titik Core Values: Logo meluncur ke kolom kiri (menggantikan ilustrasi mesin) & berdiri tegak lurus (tidak miring)
        if (coreValuesSection) {
            const rawValuesY = anchorCoreValues
                ? docCenterY(anchorCoreValues)
                : docCenterY(coreValuesSection);
            const valuesY = Math.max(prevY + 120, Math.min(rawValuesY, maxReachableProbeY - 40));
            lastRotY += 360;
            const valuesSide = wide ? -1 : 0;
            // Beri dwell datar (Â±55px) agar logo tegak lurus sempurna saat berhenti di posisi Core Values
            keyframes.push({ y: Math.max(prevY + 80, valuesY - 55), side: valuesSide, rotY: lastRotY, offsetY: 0 });
            keyframes.push({ y: Math.min(maxReachableProbeY - 25, valuesY + 55), side: valuesSide, rotY: lastRotY, offsetY: 0 });
            prevY = Math.min(maxReachableProbeY - 25, valuesY + 55);
        }

        // Titik Partner: Logo berputar & mengarah kembali ke TENGAH lalu tertutup penuh di belakang section partner.png (z-30)
        if (partnersSection) {
            const rawPartnersY = docCenterY(partnersSection);
            const partnersY = Math.max(prevY + 120, Math.min(rawPartnersY, maxReachableProbeY - 10));
            lastRotY += 360;
            keyframes.push({ y: partnersY, side: 0, rotY: lastRotY, offsetY: 0 });
        }

        return keyframes;
    };

    const sampleScrollTargets = () => {
        const wide = isWideLayout();
        const vh = window.innerHeight || 800;
        const heroHeight = heroSection.offsetHeight || 400;
        const heroTransitionSpan = Math.max(160, heroHeight * 0.58);

        // Saat scrollY = 0 -> heroBlend = 1; turun melewati hero -> heroBlend = 0
        const rawHeroExit = clamp(window.scrollY / heroTransitionSpan, 0, 1);
        targetHeroBlend = 1 - easeInOutSine(rawHeroExit);

        const keyframes = computeKeyframes();
        const probeY = window.scrollY + (wide ? vh * 0.54 : vh * 0.5);

        let zigSide = keyframes[0].side;
        let zigRotY = keyframes[0].rotY;
        let zigOffsetY = keyframes[0].offsetY;

        if (probeY <= keyframes[0].y) {
            zigSide = keyframes[0].side;
            zigRotY = keyframes[0].rotY;
            zigOffsetY = keyframes[0].offsetY;
        } else if (probeY >= keyframes[keyframes.length - 1].y) {
            const last = keyframes[keyframes.length - 1];
            zigSide = last.side;
            zigRotY = last.rotY;
            zigOffsetY = last.offsetY;
        } else {
            for (let i = 0; i < keyframes.length - 1; i++) {
                const a = keyframes[i];
                const b = keyframes[i + 1];
                if (probeY >= a.y && probeY <= b.y) {
                    const rawT = (probeY - a.y) / Math.max(1, b.y - a.y);
                    const t = easeInOutSine(rawT);
                    zigSide = a.side + (b.side - a.side) * t;
                    zigRotY = a.rotY + (b.rotY - a.rotY) * t;
                    zigOffsetY = a.offsetY + (b.offsetY - a.offsetY) * t;
                    break;
                }
            }
        }

        const heroY = computeHeroOffsetY();
        targetSide = zigSide * (1 - targetHeroBlend);
        targetScrollRotY = zigRotY;
        targetOffsetY = heroY * targetHeroBlend + zigOffsetY * (1 - targetHeroBlend);
    };

    const renderFrame = (now) => {
        const dt = Math.min(0.05, Math.max(0, (now - lastFrameTs) / 1000));
        lastFrameTs = now;

        const ease = !initialized || prefersReduced ? 1 : 0.13;
        initialized = true;

        currentHeroBlend += (targetHeroBlend - currentHeroBlend) * ease;
        currentSide += (targetSide - currentSide) * ease;
        currentScrollRotY += (targetScrollRotY - currentScrollRotY) * ease;
        currentOffsetY += (targetOffsetY - currentOffsetY) * ease;

        // Putar terus-menerus saat di Hero (blur), dan mereda mulus ke 0 saat turun ke Story
        if (!prefersReduced) {
            if (targetHeroBlend > 0.08) {
                idleSpinDeg = (idleSpinDeg + dt * 42 * currentHeroBlend) % 360;
            } else {
                const shortest = ((idleSpinDeg % 360) + 540) % 360 - 180;
                idleSpinDeg = shortest * 0.86;
                if (Math.abs(idleSpinDeg) < 0.08) idleSpinDeg = 0;
            }
        }

        const shortestIdle = ((idleSpinDeg % 360) + 540) % 360 - 180;
        const effectiveRotY = currentHeroBlend > 0.96
            ? currentScrollRotY + idleSpinDeg
            : currentScrollRotY + shortestIdle * currentHeroBlend;

        const rad = (effectiveRotY * Math.PI) / 180;
        const rotX = prefersReduced ? 0 : Math.sin(rad) * 8;
        // Jangan miringkan rotZ saat diam di posisi baca (termasuk Core Values) agar teks logo selalu tegak lurus
        const rotZ = 0;

        const wide = isWideLayout();
        const boundsStyle = window.getComputedStyle(bounds);
        const padX = (parseFloat(boundsStyle.paddingLeft) || 0) + (parseFloat(boundsStyle.paddingRight) || 0);
        const usableW = Math.max(0, bounds.clientWidth - padX);
        const baseSize = Math.max(120, mover.offsetWidth || 240);

        // Di Handphone: logo tetap di tengah (tx = 0) & tidak diperkecil saat melewati Company Profile
        let tx = 0;
        let scale = 1;
        if (wide) {
            const maxOffset = Math.max(0, (usableW - baseSize) * 0.5);
            const desiredOffset = Math.min(maxOffset, usableW * 0.295);
            tx = currentSide * desiredOffset;
            const heroScaleExtra = window.innerWidth >= 1024 ? 0.42 : 0.34;
            scale = 1 + currentHeroBlend * heroScaleExtra;
        } else {
            // Handphone: di Hero membesar sesuai background merah (~88% lebar), di Company & Metrik tetap besar (1.0x = 240px)
            const heroTargetSize = Math.min(heroSection.clientWidth * 0.88, heroSection.offsetHeight * 0.78);
            const heroScaleExtra = Math.max(0.2, heroTargetSize / baseSize - 1);
            scale = 1 + currentHeroBlend * heroScaleExtra;
        }

        mover.style.transform = `translate3d(${tx.toFixed(2)}px, ${currentOffsetY.toFixed(2)}px, 0)`;

        // Deteksi bersinggungan dengan teks:
        // - Saat di belakang teks Company Profile (baik Handphone maupun Tablet/Laptop) -> otomatis blur & lembut
        // - Saat keluar ke ruang kosong di atas 3 card metrik (setelah Company Profile) -> tajam tanpa blur (0px)
        // Jika logo sedang berada di area Gallery, atau mulai masuk ke belakang Partner Merek Berlisensi Resmi,
        // otomatis blur secara halus sebelum tertutup penuh di belakang Partner & Footer.
        let forceSectionBlur = 0;
        const logoRect = mover.getBoundingClientRect();
        const logoMidY = logoRect.top + logoRect.height * 0.5;

        if (gallerySection) {
            const gr = gallerySection.getBoundingClientRect();
            if (logoMidY >= gr.top && logoMidY <= gr.bottom) forceSectionBlur = 1;
        }
        if (partnersSection) {
            const pr = partnersSection.getBoundingClientRect();
            if (logoRect.bottom >= pr.top - 24) {
                const enterRatio = clamp((logoRect.bottom - (pr.top - 24)) / 90, 0, 1);
                forceSectionBlur = Math.max(forceSectionBlur, enterRatio);
            }
        }

        const targetOverlap = currentHeroBlend < 0.5
            ? Math.max(computeTextOverlap(mover, wide), forceSectionBlur)
            : 0;
        currentOverlap += (targetOverlap - currentOverlap) * (prefersReduced ? 1 : 0.18);

        const heroBlur = currentHeroBlend * (wide ? 6 : 4.5);
        const overlapBlur = currentOverlap * (wide ? 7 : 6.5);
        const blurPx = Math.max(heroBlur, overlapBlur);

        const heroOpacity = 0.6 + (1 - currentHeroBlend) * 0.4;
        const overlapOpacity = 1 - currentOverlap * (wide ? 0.48 : 0.56);
        const logoOpacity = Math.min(heroOpacity, overlapOpacity);

        fx.style.transform = `scale(${scale.toFixed(3)})`;
        fx.style.filter = blurPx > 0.05 ? `blur(${blurPx.toFixed(2)}px)` : 'none';
        fx.style.opacity = logoOpacity.toFixed(3);
        coin.style.transform = `rotateY(${effectiveRotY.toFixed(2)}deg) rotateX(${rotX.toFixed(2)}deg) rotateZ(${rotZ.toFixed(2)}deg)`;

        if (shadow) {
            const scaleX = 0.4 + 0.6 * Math.abs(Math.cos(rad));
            const shadowAlpha = Math.max(0, (1 - currentHeroBlend * 1.4) * (1 - currentOverlap * 0.85));
            shadow.style.opacity = shadowAlpha.toFixed(3);
            shadow.style.transform = `translateX(-50%) scaleX(${scaleX.toFixed(3)})`;
        }

        const keepSpinningInHero = !prefersReduced && (targetHeroBlend > 0.02 || currentHeroBlend > 0.02);
        const settled =
            !keepSpinningInHero &&
            Math.abs(targetHeroBlend - currentHeroBlend) < 0.001 &&
            Math.abs(targetSide - currentSide) < 0.0005 &&
            Math.abs(targetScrollRotY - currentScrollRotY) < 0.05 &&
            Math.abs(targetOffsetY - currentOffsetY) < 0.05 &&
            Math.abs(targetOverlap - currentOverlap) < 0.005 &&
            Math.abs(idleSpinDeg) < 0.08;

        if (!settled) {
            rafId = requestAnimationFrame(renderFrame);
        } else {
            rafId = null;
        }
    };

    const scheduleRender = () => {
        if (!rafId) {
            lastFrameTs = performance.now();
            rafId = requestAnimationFrame(renderFrame);
        }
    };

    window.addEventListener(
        'scroll',
        () => {
            sampleScrollTargets();
            scheduleRender();
        },
        { passive: true },
    );

    window.addEventListener('resize', () => {
        initialized = false;
        sampleScrollTargets();
        scheduleRender();
    });

    sampleScrollTargets();
    scheduleRender();
}

// 4L. Smooth Stat Counter Animation (Company Profile Metrics)
export function initStatCounters() {
    const counters = document.querySelectorAll('[data-stat-counter]');
    if (!counters.length) return;

    const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (prefersReduced || typeof IntersectionObserver === 'undefined') return;

    const formatValue = (num, format) => (format === 'comma' ? num.toLocaleString('en-US') : String(num));

    const animateCounter = (el) => {
        const target = Number(el.dataset.statTarget || 0);
        const prefix = el.dataset.statPrefix || '';
        const format = el.dataset.statFormat || 'comma';
        const start = format === 'year' ? Math.max(1900, target - 45) : 0;
        const duration = 1100;
        const startTs = performance.now();

        const tick = (now) => {
            const progress = Math.min(1, (now - startTs) / duration);
            const eased = 1 - Math.pow(1 - progress, 3);
            const current = Math.round(start + (target - start) * eased);
            el.textContent = `${prefix}${formatValue(current, format)}`;
            if (progress < 1) {
                requestAnimationFrame(tick);
            }
        };

        requestAnimationFrame(tick);
    };

    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    animateCounter(entry.target);
                    observer.unobserve(entry.target);
                }
            });
        },
        { threshold: 0.35 },
    );

    counters.forEach((el) => observer.observe(el));
}

