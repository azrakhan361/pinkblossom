document.addEventListener('DOMContentLoaded', () => {
    const container = document.getElementById('canvas-container');
    if (!container) return;

    // SCENE, CAMERA, RENDERER
    const scene = new THREE.Scene();

    const fov = 75;
    const aspect = container.clientWidth / container.clientHeight;
    const near = 0.1;
    const far = 1000;
    const camera = new THREE.PerspectiveCamera(fov, aspect, near, far);
    camera.position.z = 4.5; // Closer camera = Larger object

    const renderer = new THREE.WebGLRenderer({ alpha: true, antialias: true });
    renderer.setSize(container.clientWidth, container.clientHeight);
    renderer.setPixelRatio(window.devicePixelRatio);
    container.appendChild(renderer.domElement);

    // BOTTLE GROUP
    const bottleGroup = new THREE.Group();
    scene.add(bottleGroup);

    // MATERIALS
    // MATERIALS
    const glassMaterial = new THREE.MeshPhysicalMaterial({
        color: 0xffffff,
        metalness: 0.1,
        roughness: 0.05,
        transmission: 0.95,
        thickness: 1.5,
        ior: 1.5,
        clearcoat: 1.0,
        clearcoatRoughness: 0.01,
        transparent: true,
        opacity: 1.0,
        side: THREE.DoubleSide
    });

    const liquidMaterial = new THREE.MeshPhysicalMaterial({
        color: 0xff69b4,         // Deep Pink to be visible
        metalness: 0.0,
        roughness: 0.2,
        transmission: 0.6,       // Less transparent
        ior: 1.33,
        transparent: true,
        opacity: 0.9,
        side: THREE.FrontSide
    });

    const goldMaterial = new THREE.MeshStandardMaterial({
        color: 0xFFD700,         // Rich Gold
        metalness: 1.0,
        roughness: 0.3,
    });

    // GEOMETRY: BOTTLE BODY (Curved/Lathe for premium look)
    // Define the profile of the bottle
    const bottlePoints = [];
    // Use a spline curve for smooth profile
    // Points are (x/radius, y/height) relative to bottom center
    const curve = new THREE.SplineCurve([
        new THREE.Vector2(0, 0),         // Bottom Center
        new THREE.Vector2(0.8, 0),       // Flat base mostly
        new THREE.Vector2(1.8, 0.5),     // Wide smooth bottom curve
        new THREE.Vector2(2.0, 1.5),     // Widest point (Belly)
        new THREE.Vector2(1.8, 2.5),     // Gently tapering up
        new THREE.Vector2(0.9, 3.8),     // Narrowing to neck
        new THREE.Vector2(0.6, 4.2)      // Neck connection
    ]);

    // Get points from the spline
    const points = curve.getPoints(50);
    const bodyGeometry = new THREE.LatheGeometry(points, 64);

    // Adjust UVs for label mapping if needed, but for now standard wrapping

    const bottleBody = new THREE.Mesh(bodyGeometry, glassMaterial);
    // Lathe geometry starts at 0,0,0 usually. Center it vertically?
    // The profile goes from y=0 to y=4.0.
    // Let's center the pivot.
    bodyGeometry.computeBoundingBox();
    const height = 4.0;
    bottleBody.position.y = -height / 2;
    bottleGroup.add(bottleBody);

    // GEOMETRY: LIQUID (Inside Teardrop)
    // offset slightly for glass thickness
    const liquidCurve = new THREE.SplineCurve([
        new THREE.Vector2(0, 0.2),
        new THREE.Vector2(0.6, 0.2),
        new THREE.Vector2(1.6, 0.6),
        new THREE.Vector2(1.8, 1.5),
        new THREE.Vector2(1.6, 2.4),
        new THREE.Vector2(0.7, 3.6),
        new THREE.Vector2(0.5, 4.0)
    ]);
    const liquidGeomPoints = liquidCurve.getPoints(64);
    const liquidGeometry = new THREE.LatheGeometry(liquidGeomPoints, 64);
    const liquid = new THREE.Mesh(liquidGeometry, liquidMaterial);
    liquid.position.y = -2.0;
    bottleGroup.add(liquid);

    // GEOMETRY: BOTTLE NECK (Metal collar)
    const neckGeometry = new THREE.CylinderGeometry(0.52, 0.52, 0.6, 32);
    const neck = new THREE.Mesh(neckGeometry, goldMaterial);
    neck.position.y = -height / 2 + 4.0 + 0.3; // Top of body + half neck height
    bottleGroup.add(neck);

    // GEOMETRY: CAP
    // A spherical or rounded cap looks more premium? Or a crystal block?
    // Let's go with a rounded box (crystal) or a sphere. 
    // Let's stick to the previous gold/crystal vibe but make it a nice Sphere or chamfered box.
    // Let's try a rounded cube (Box with large bevel) or just a Sphere for 'Pearl' look?
    // User asked for shape change. A crystal cap is nice.
    const capGeometry = new THREE.CylinderGeometry(0.7, 0.7, 0.8, 8); // Octagonal prism cap
    const cap = new THREE.Mesh(capGeometry, new THREE.MeshPhysicalMaterial({
        color: 0xffffff,
        metalness: 0.1,
        roughness: 0.1,
        transmission: 0.9,
        clearcoat: 1.0,
        opacity: 0.9,
        transparent: true
    }));
    cap.position.y = -height / 2 + 4.0 + 0.6 + 0.4;
    bottleGroup.add(cap);

    // Internal gold stem in cap?
    const stemGeo = new THREE.CylinderGeometry(0.1, 0.1, 1.0, 16);
    const stem = new THREE.Mesh(stemGeo, goldMaterial);
    stem.position.y = -0.4; // relative to cap
    cap.add(stem);


    // LABEL TEXTURE (Same procedural functionality, just re-applied)
    const canvas = document.createElement('canvas');
    canvas.width = 512;
    canvas.height = 256;
    const context = canvas.getContext('2d');

    // Background (Semi-transparent light pink for luxury feel)
    context.fillStyle = 'rgba(255, 240, 245, 0.9)';
    context.fillRect(0, 0, 512, 256);

    // Border
    context.lineWidth = 10;
    context.strokeStyle = '#D4AF37'; // Gold border
    context.strokeRect(5, 5, 502, 246);

    // Text
    context.font = 'bold 50px "Playfair Display", serif';
    context.fillStyle = '#C71585'; // Medium Violet Red
    context.textAlign = 'center';
    context.textBaseline = 'middle';
    context.fillText('PinkBlossom', 256, 128);

    // Subtext
    context.font = 'italic 30px "Lato", sans-serif';
    context.fillStyle = '#666666';
    context.fillText('EAU DE PARFUM', 256, 180);

    const labelTexture = new THREE.CanvasTexture(canvas);

    // GEOMETRY: LABEL 
    // For a curved bottle, a Plane slightly curved or just a small curved plate.
    // We can use a cylinder segment that matches the 'widest' part where the label goes.
    // Label at height ~2.0 (relative to bottom), which is y=0 in our group coordinates?
    // Body is centered at -2.0. So y=2.0 is at group center 0.

    // Radius at height 2.0 (approximately middle of curve) is ~1.6.
    const labelRadius = 1.62;
    const labelHeight = 1.2;
    const labelGeo = new THREE.CylinderGeometry(labelRadius, labelRadius, labelHeight, 64, 1, true, -Math.PI / 4, Math.PI / 2);

    const labelMat = new THREE.MeshBasicMaterial({
        map: labelTexture,
        transparent: true,
        opacity: 0.9,
        side: THREE.DoubleSide
    });
    const label = new THREE.Mesh(labelGeo, labelMat);
    label.position.y = 0.2; // Slightly above center of gravity
    bottleGroup.add(label);

    // Chrome/Edge helper: High quality
    // Removing wireframe for cleaner look on curved surface


    // PARTICLES (Floating Gold Dust)
    const particlesGeometry = new THREE.BufferGeometry();
    const particlesCount = 150;
    const posArray = new Float32Array(particlesCount * 3);

    for (let i = 0; i < particlesCount * 3; i++) {
        posArray[i] = (Math.random() - 0.5) * 12;
    }

    particlesGeometry.setAttribute('position', new THREE.BufferAttribute(posArray, 3));
    const particlesMaterial = new THREE.PointsMaterial({
        size: 0.04,
        color: 0xD4AF37,
        transparent: true,
        opacity: 0.6,
    });
    const particlesMesh = new THREE.Points(particlesGeometry, particlesMaterial);
    scene.add(particlesMesh);

    // LIGHTING - Studio Setup
    // Ambient
    const ambientLight = new THREE.AmbientLight(0xffffff, 0.7);
    scene.add(ambientLight);

    // Main Key Light
    const spotLight = new THREE.SpotLight(0xffffff, 1.2);
    spotLight.position.set(10, 10, 10);
    spotLight.angle = Math.PI / 6;
    spotLight.penumbra = 0.5;
    spotLight.castShadow = true;
    scene.add(spotLight);

    // Rim Light 1 (Cool)
    const rimLight1 = new THREE.PointLight(0xe6f7ff, 2.0);
    rimLight1.position.set(-10, 5, -5);
    scene.add(rimLight1);

    // Rim Light 2 (Warm / Pink)
    const rimLight2 = new THREE.PointLight(0xffc0cb, 2.0);
    rimLight2.position.set(5, -5, -5);
    scene.add(rimLight2);

    // Bottom glow
    const bottomLight = new THREE.PointLight(0xff69b4, 1.0);
    bottomLight.position.set(0, -5, 0);
    scene.add(bottomLight);

    // INTERACTION
    let mouseX = 0;
    let mouseY = 0;
    let targetX = 0;
    let targetY = 0;

    const windowHalfX = window.innerWidth / 2;
    const windowHalfY = window.innerHeight / 2;

    document.addEventListener('mousemove', (event) => {
        mouseX = (event.clientX / window.innerWidth) * 2 - 1;
        mouseY = -(event.clientY / window.innerHeight) * 2 + 1;
    });

    // ANIMATION LOOP
    const clock = new THREE.Clock();

    function animate() {
        requestAnimationFrame(animate);

        const elapsedTime = clock.getElapsedTime();

        // Rotate Bottle Group
        // Continuous slow rotation
        bottleGroup.rotation.y += 0.005;

        // Floating effect
        bottleGroup.position.y = Math.sin(elapsedTime * 0.8) * 0.1;

        // Mouse interaction
        targetX = mouseX * 0.5;
        targetY = mouseY * 0.5;

        // Smooth tilt
        bottleGroup.rotation.x += 0.05 * (targetY - bottleGroup.rotation.x);
        bottleGroup.rotation.z += 0.05 * (-targetX - bottleGroup.rotation.z); // Tilt sideways

        // Particles rotation
        particlesMesh.rotation.y = -elapsedTime * 0.05;

        renderer.render(scene, camera);
    }
    animate();

    // RESIZE HANDLER
    window.addEventListener('resize', () => {
        const width = container.clientWidth;
        const height = container.clientHeight;

        renderer.setSize(width, height);
        camera.aspect = width / height;
        camera.updateProjectionMatrix();
    });
});
