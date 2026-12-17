import * as THREE from 'three';
import { OrbitControls } from 'three/addons/controls/OrbitControls.js';
import { GLTFLoader } from 'three/addons/loaders/GLTFLoader.js';

const canvas = document.querySelector('#simulator-canvas');

if (canvas && !canvas.dataset.initialized) {
    canvas.dataset.initialized = '1';

    const stage = canvas.closest('.sim3d-stage');
    const status = document.querySelector('#sim3d-status');
    const modelName = document.querySelector('#sim3d-model-name');
    const scene = new THREE.Scene();
    scene.background = new THREE.Color('#101a17');

    const camera = new THREE.PerspectiveCamera(38, 1, 0.1, 100);
    camera.position.set(5.5, 3.3, 7.5);

    const renderer = new THREE.WebGLRenderer({ canvas, antialias: true, alpha: false });
    renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, 2));
    renderer.outputColorSpace = THREE.SRGBColorSpace;
    renderer.toneMapping = THREE.ACESFilmicToneMapping;
    renderer.toneMappingExposure = 1.15;

    scene.add(new THREE.HemisphereLight(0xd9eee1, 0x26352d, 2.1));
    const key = new THREE.DirectionalLight(0xffffff, 3.0);
    key.position.set(4, 7, 5);
    scene.add(key);
    const fill = new THREE.DirectionalLight(0x78b998, 1.3);
    fill.position.set(-5, 2, -4);
    scene.add(fill);

    const floor = new THREE.Mesh(
        new THREE.CircleGeometry(7, 80),
        new THREE.MeshStandardMaterial({ color: 0x1b2b24, roughness: 0.88 })
    );
    floor.rotation.x = -Math.PI / 2;
    floor.position.y = -1.25;
    scene.add(floor);
    const grid = new THREE.GridHelper(12, 24, 0x416b55, 0x294437);
    grid.position.y = -1.23;
    scene.add(grid);

    const controls = new OrbitControls(camera, renderer.domElement);
    controls.target.set(0, 0, 0);
    controls.enableDamping = true;
    controls.dampingFactor = 0.06;
    controls.minDistance = 3;
    controls.maxDistance = 15;
    controls.maxPolarAngle = Math.PI * 0.86;

    // Neutral display pedestal used until an approved static GLB is supplied.
    const pedestal = new THREE.Group();
    const plinth = new THREE.Mesh(
        new THREE.CylinderGeometry(1.65, 1.8, 0.22, 64),
        new THREE.MeshStandardMaterial({ color: 0x30483b, metalness: .45, roughness: .38 })
    );
    plinth.position.y = -1.08;
    pedestal.add(plinth);
    const ring = new THREE.Mesh(
        new THREE.TorusGeometry(1.42, .025, 12, 100),
        new THREE.MeshStandardMaterial({ color: 0x9dbb8c, metalness: .65, roughness: .25 })
    );
    ring.rotation.x = Math.PI / 2;
    ring.position.y = -.94;
    pedestal.add(ring);
    const marker = new THREE.Mesh(
        new THREE.IcosahedronGeometry(.78, 1),
        new THREE.MeshStandardMaterial({ color: 0x6eaa86, metalness: .42, roughness: .32 })
    );
    marker.position.y = -.05;
    pedestal.add(marker);
    scene.add(pedestal);

    function resize() {
        const w = Math.max(1, canvas.clientWidth);
        const h = Math.max(1, canvas.clientHeight);
        camera.aspect = w / h;
        camera.updateProjectionMatrix();
        renderer.setSize(w, h, false);
    }
    const observer = new ResizeObserver(resize);
    observer.observe(stage || canvas);
    resize();

    document.querySelector('#sim3d-home')?.addEventListener('click', () => {
        controls.reset();
        camera.position.set(5.5, 3.3, 7.5);
        controls.target.set(0, 0, 0);
        controls.update();
    });
    document.querySelector('#sim3d-zoom-in')?.addEventListener('click', () => {
        camera.position.multiplyScalar(.88);
        controls.update();
    });
    document.querySelector('#sim3d-zoom-out')?.addEventListener('click', () => {
        camera.position.multiplyScalar(1.12);
        controls.update();
    });

    // The local model path is intentionally a placeholder. Place an authorized,
    // static external-recognition model at public/models/ak/model.glb.
    const loader = new GLTFLoader();
    loader.load(
        '/models/ak/model.glb',
        (gltf) => {
            scene.remove(pedestal);
            const model = gltf.scene;
            const box = new THREE.Box3().setFromObject(model);
            const size = box.getSize(new THREE.Vector3());
            const center = box.getCenter(new THREE.Vector3());
            model.position.sub(center);
            const largest = Math.max(size.x, size.y, size.z) || 1;
            model.scale.setScalar(3.2 / largest);
            model.traverse((obj) => {
                if (obj.isMesh) {
                    obj.castShadow = true;
                    obj.receiveShadow = true;
                }
            });
            scene.add(model);
            modelName.textContent = 'MÔ HÌNH 3D ĐÃ NẠP';
            status.textContent = 'ĐÃ NẠP TÀI NGUYÊN 3D';
            status.classList.add('is-ready');
        },
        undefined,
        () => {
            modelName.textContent = 'CHƯA CÓ TỆP MÔ HÌNH 3D';
            status.textContent = 'ĐANG CHỜ TÀI NGUYÊN GLB';
            status.classList.remove('is-ready');
        }
    );

    function animate() {
        requestAnimationFrame(animate);
        controls.update();
        renderer.render(scene, camera);
    }
    animate();
}
