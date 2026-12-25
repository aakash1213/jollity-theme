/**
 * Jollity 3D scenes (three.js). Built to assets/js/scene3d.min.js with esbuild:
 *   npx esbuild assets/src/scene3d.js --bundle --minify --format=esm --outfile=assets/js/scene3d.min.js
 *
 * Scenes: "hero" (knowledge core with orbiting skills), "orb" (minimal), "wave" (particle wave).
 */
import {
	WebGLRenderer,
	Scene,
	PerspectiveCamera,
	Group,
	Color,
	IcosahedronGeometry,
	OctahedronGeometry,
	BoxGeometry,
	TorusGeometry,
	TorusKnotGeometry,
	SphereGeometry,
	EdgesGeometry,
	BufferGeometry,
	Float32BufferAttribute,
	MeshPhysicalMaterial,
	MeshStandardMaterial,
	MeshBasicMaterial,
	LineBasicMaterial,
	PointsMaterial,
	Mesh,
	LineSegments,
	Points,
	InstancedMesh,
	Object3D,
	AmbientLight,
	DirectionalLight,
	PointLight,
	CanvasTexture,
	AdditiveBlending,
	SRGBColorSpace,
	MathUtils,
} from 'three';

function cssColor( name, fallback ) {
	const v = getComputedStyle( document.documentElement ).getPropertyValue( name ).trim();
	try {
		return new Color( v || fallback );
	} catch ( e ) {
		return new Color( fallback );
	}
}

function dotTexture() {
	const c = document.createElement( 'canvas' );
	c.width = c.height = 64;
	const g = c.getContext( '2d' );
	const grd = g.createRadialGradient( 32, 32, 0, 32, 32, 32 );
	grd.addColorStop( 0, 'rgba(255,255,255,1)' );
	grd.addColorStop( 0.35, 'rgba(255,255,255,0.8)' );
	grd.addColorStop( 1, 'rgba(255,255,255,0)' );
	g.fillStyle = grd;
	g.fillRect( 0, 0, 64, 64 );
	const t = new CanvasTexture( c );
	t.colorSpace = SRGBColorSpace;
	return t;
}

function particles( count, rMin, rMax, color, size, tex ) {
	const pos = new Float32Array( count * 3 );
	for ( let i = 0; i < count; i++ ) {
		const r = MathUtils.lerp( rMin, rMax, Math.random() );
		const th = Math.random() * Math.PI * 2;
		const ph = Math.acos( 2 * Math.random() - 1 );
		pos[ i * 3 ] = r * Math.sin( ph ) * Math.cos( th );
		pos[ i * 3 + 1 ] = r * Math.sin( ph ) * Math.sin( th ) * 0.7;
		pos[ i * 3 + 2 ] = r * Math.cos( ph );
	}
	const geo = new BufferGeometry();
	geo.setAttribute( 'position', new Float32BufferAttribute( pos, 3 ) );
	return new Points(
		geo,
		new PointsMaterial( { color, size, map: tex, transparent: true, depthWrite: false, blending: AdditiveBlending, opacity: 0.85, sizeAttenuation: true } )
	);
}

function buildCore( scene, c, opts ) {
	const root = new Group();
	scene.add( root );

	// Glossy faceted core.
	const core = new Mesh(
		new IcosahedronGeometry( opts.coreSize, 1 ),
		new MeshPhysicalMaterial( {
			color: c.primary,
			emissive: c.accent,
			emissiveIntensity: 0.18,
			metalness: 0.35,
			roughness: 0.22,
			clearcoat: 1,
			clearcoatRoughness: 0.15,
			flatShading: true,
		} )
	);
	root.add( core );

	// Inner glow sphere.
	const glow = new Mesh(
		new SphereGeometry( opts.coreSize * 0.62, 32, 32 ),
		new MeshBasicMaterial( { color: c.accent, transparent: true, opacity: 0.25 } )
	);
	root.add( glow );

	// Wire shell + glowing nodes at its vertices.
	const shellGeo = new IcosahedronGeometry( opts.coreSize * 1.38, 1 );
	const shell = new LineSegments(
		new EdgesGeometry( shellGeo ),
		new LineBasicMaterial( { color: c.accent, transparent: true, opacity: 0.45 } )
	);
	root.add( shell );

	const verts = shellGeo.getAttribute( 'position' );
	const unique = [];
	const seen = new Set();
	for ( let i = 0; i < verts.count; i++ ) {
		const key = [ verts.getX( i ), verts.getY( i ), verts.getZ( i ) ].map( ( n ) => n.toFixed( 3 ) ).join( ',' );
		if ( ! seen.has( key ) ) {
			seen.add( key );
			unique.push( [ verts.getX( i ), verts.getY( i ), verts.getZ( i ) ] );
		}
	}
	const nodes = new InstancedMesh(
		new SphereGeometry( 0.045, 12, 12 ),
		new MeshBasicMaterial( { color: c.warm } ),
		unique.length
	);
	const dummy = new Object3D();
	unique.forEach( ( v, i ) => {
		dummy.position.set( v[ 0 ], v[ 1 ], v[ 2 ] );
		dummy.updateMatrix();
		nodes.setMatrixAt( i, dummy.matrix );
	} );
	shell.add( nodes );

	// Orbit rings with satellites.
	const sats = [];
	const satDefs = [
		{ geo: new BoxGeometry( 0.34, 0.34, 0.34 ), color: c.warm },
		{ geo: new OctahedronGeometry( 0.26 ), color: c.accent },
		{ geo: new TorusKnotGeometry( 0.15, 0.05, 80, 12 ), color: new Color( '#ffffff' ) },
	];
	for ( let i = 0; i < opts.rings; i++ ) {
		const ringGroup = new Group();
		ringGroup.rotation.set( 1.2 + i * 0.5, i * 0.9, i * 0.35 );
		const radius = opts.coreSize * ( 1.85 + i * 0.32 );
		const ring = new Mesh(
			new TorusGeometry( radius, 0.012, 8, 180 ),
			new MeshBasicMaterial( { color: i === 1 ? c.warm : c.accent, transparent: true, opacity: 0.55 } )
		);
		ringGroup.add( ring );
		if ( opts.satellites ) {
			const def = satDefs[ i % satDefs.length ];
			const sat = new Mesh(
				def.geo,
				new MeshStandardMaterial( { color: def.color, metalness: 0.4, roughness: 0.3, emissive: def.color, emissiveIntensity: 0.15 } )
			);
			ringGroup.add( sat );
			sats.push( { mesh: sat, radius, speed: 0.35 + i * 0.12, offset: i * 2.1 } );
		}
		root.add( ringGroup );
	}

	const tex = dotTexture();
	const dust = particles( opts.particles, opts.coreSize * 2.2, opts.coreSize * 4.6, c.accent, 0.06, tex );
	scene.add( dust );

	// Lights.
	scene.add( new AmbientLight( 0xffffff, 0.55 ) );
	const key = new DirectionalLight( 0xffffff, 1.6 );
	key.position.set( 3, 4, 5 );
	scene.add( key );
	const p1 = new PointLight( c.accent, 18, 20 );
	p1.position.set( -3, -2, 2 );
	scene.add( p1 );
	const p2 = new PointLight( c.warm, 12, 20 );
	p2.position.set( 3, -1, -2 );
	scene.add( p2 );

	return {
		update( t, pointer ) {
			root.rotation.y += ( pointer.x * 0.5 - root.rotation.y ) * 0.04 + 0.0;
			root.rotation.x += ( -pointer.y * 0.35 - root.rotation.x ) * 0.04;
			core.rotation.y = t * 0.25;
			core.rotation.x = t * 0.12;
			shell.rotation.y = -t * 0.12;
			shell.rotation.z = t * 0.05;
			glow.scale.setScalar( 1 + Math.sin( t * 2 ) * 0.06 );
			dust.rotation.y = t * 0.03;
			sats.forEach( ( s ) => {
				const a = t * s.speed + s.offset;
				s.mesh.position.set( Math.cos( a ) * s.radius, Math.sin( a ) * s.radius, 0 );
				s.mesh.rotation.x = t * 1.2;
				s.mesh.rotation.y = t * 0.8;
			} );
			root.position.y = Math.sin( t * 0.8 ) * 0.08;
		},
	};
}

function buildWave( scene, c ) {
	const cols = 110;
	const rows = 46;
	const sep = 0.32;
	const pos = new Float32Array( cols * rows * 3 );
	let k = 0;
	for ( let i = 0; i < cols; i++ ) {
		for ( let j = 0; j < rows; j++ ) {
			pos[ k++ ] = ( i - cols / 2 ) * sep;
			pos[ k++ ] = 0;
			pos[ k++ ] = ( j - rows / 2 ) * sep;
		}
	}
	const geo = new BufferGeometry();
	geo.setAttribute( 'position', new Float32BufferAttribute( pos, 3 ) );
	const pts = new Points(
		geo,
		new PointsMaterial( { color: c.accent, size: 0.09, map: dotTexture(), transparent: true, opacity: 0.75, depthWrite: false, blending: AdditiveBlending } )
	);
	pts.position.y = -1.6;
	scene.add( pts );
	const attr = geo.getAttribute( 'position' );
	return {
		update( t, pointer ) {
			let n = 0;
			for ( let i = 0; i < cols; i++ ) {
				for ( let j = 0; j < rows; j++ ) {
					const x = attr.array[ n * 3 ];
					const z = attr.array[ n * 3 + 2 ];
					attr.array[ n * 3 + 1 ] = Math.sin( x * 0.35 + t * 1.1 ) * 0.55 + Math.cos( z * 0.45 + t * 0.9 ) * 0.45;
					n++;
				}
			}
			attr.needsUpdate = true;
			pts.rotation.y = pointer.x * 0.08;
		},
	};
}

export function mount( el, type, opts = {} ) {
	if ( el.__jecMounted ) return;
	el.__jecMounted = true;

	const colors = {
		primary: cssColor( '--c-primary', '#136469' ),
		accent: cssColor( '--c-accent', '#29b6bf' ),
		warm: cssColor( '--c-warm', '#f5a524' ),
	};

	const renderer = new WebGLRenderer( { antialias: true, alpha: true, powerPreference: 'low-power' } );
	renderer.setPixelRatio( Math.min( window.devicePixelRatio || 1, 1.75 ) );
	renderer.outputColorSpace = SRGBColorSpace;
	el.appendChild( renderer.domElement );

	const scene = new Scene();
	const camera = new PerspectiveCamera( 40, 1, 0.1, 100 );
	let world;
	if ( type === 'wave' ) {
		camera.position.set( 0, 3.2, 9 );
		camera.lookAt( 0, -1, 0 );
		world = buildWave( scene, colors );
	} else if ( type === 'orb' ) {
		camera.position.set( 0, 0, 7 );
		world = buildCore( scene, colors, { coreSize: 1.0, rings: 2, satellites: true, particles: 220 } );
	} else {
		camera.position.set( 0, 0, 7.4 );
		world = buildCore( scene, colors, { coreSize: 1.15, rings: 3, satellites: true, particles: 650 } );
	}
	const baseZ = camera.position.z;

	function resize() {
		const w = el.clientWidth || 1;
		const h = el.clientHeight || 1;
		renderer.setSize( w, h, false );
		camera.aspect = w / h;
		// Keep the subject inside narrow (portrait) containers.
		camera.position.z = camera.aspect < 1 && type !== 'wave' ? baseZ / Math.max( camera.aspect, 0.55 ) : baseZ;
		camera.updateProjectionMatrix();
	}
	resize();
	if ( 'ResizeObserver' in window ) {
		new ResizeObserver( resize ).observe( el );
	} else {
		window.addEventListener( 'resize', resize );
	}

	const pointer = { x: 0, y: 0 };
	if ( ! opts.reduce ) {
		window.addEventListener(
			'pointermove',
			( e ) => {
				pointer.x = ( e.clientX / window.innerWidth ) * 2 - 1;
				pointer.y = ( e.clientY / window.innerHeight ) * 2 - 1;
			},
			{ passive: true }
		);
	}

	let visible = true;
	let running = false;
	const start = performance.now();
	function frame() {
		if ( ! visible || document.hidden ) {
			running = false;
			return;
		}
		const t = ( performance.now() - start ) / 1000;
		world.update( t, pointer );
		renderer.render( scene, camera );
		requestAnimationFrame( frame );
	}
	function play() {
		if ( running || opts.reduce ) return;
		running = true;
		requestAnimationFrame( frame );
	}

	if ( opts.reduce ) {
		world.update( 2, pointer );
		renderer.render( scene, camera );
	} else {
		new IntersectionObserver( ( entries ) => {
			visible = entries[ 0 ].isIntersecting;
			if ( visible ) play();
		} ).observe( el );
		document.addEventListener( 'visibilitychange', () => {
			if ( ! document.hidden ) play();
		} );
		play();
	}
	el.classList.add( 'is-ready' );
}
