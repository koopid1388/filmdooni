/* Hanane Creative Studio — cinematic 3D studio (Three.js) */
import * as THREE from '../vendor/three.module.min.js';

const section = document.querySelector( '[data-studio]' );
const stage = section ? section.querySelector( '.hero__stage' ) : null;
const canvas = document.getElementById( 'studio-canvas' );
const toolbar = section ? section.querySelector( '.hero__toolbar' ) : null;
const tip = section ? section.querySelector( '[data-studio-tip]' ) : null;
const anchorList = section ? section.querySelector( '[data-studio-anchors]' ) : null;
const config = window.hananeStudio || {};

/**
 * Keep the page usable when WebGL, motion preferences or the viewport
 * make the 3D scene a bad idea.
 */
function useFallback() {
	if ( ! section ) {
		return;
	}
	section.classList.add( 'is-fallback', 'hero--no-webgl', 'is-ready' );
}

if ( section && stage && canvas ) {
	boot();
}

function boot() {
	if ( window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches ) {
		return useFallback();
	}

	/* Mobile gets the poster gradient instead of a heavy scene. */
	if ( window.matchMedia( '(max-width: 640px)' ).matches ) {
		return useFallback();
	}

	/* The admin "render quality" setting overrides the automatic device check. */
	const quality = String( config.quality || 'auto' );
	const small = 'low' === quality ? true : ( 'high' === quality ? false : window.matchMedia( '(max-width: 1024px)' ).matches );

	let renderer;
	try {
		renderer = new THREE.WebGLRenderer( {
			canvas,
			antialias: ! small,
			powerPreference: 'high-performance'
		} );
	} catch ( error ) {
		return useFallback();
	}
	if ( ! renderer || ! renderer.getContext() ) {
		return useFallback();
	}

	renderer.setPixelRatio( Math.min( window.devicePixelRatio || 1, small ? 1.3 : 1.75 ) );
	renderer.shadowMap.enabled = ! small;
	renderer.shadowMap.type = THREE.PCFSoftShadowMap;
	renderer.toneMapping = THREE.ACESFilmicToneMapping;
	renderer.toneMappingExposure = 1.06;

	/* ---------- scene ---------- */
	const scene = new THREE.Scene();
	scene.background = new THREE.Color( 0x171512 );
	scene.fog = new THREE.Fog( 0x1B1915, 30, 76 );

	const camera = new THREE.PerspectiveCamera( 50, 1, 0.1, 220 );

	const stoneMat = new THREE.MeshStandardMaterial( { color: 0xCEC2AC, roughness: 0.55, metalness: 0.06 } );
	const wallMat = new THREE.MeshStandardMaterial( { color: 0x3A342B, roughness: 0.94, metalness: 0.02 } );
	const frameMat = new THREE.MeshStandardMaterial( { color: 0x2A2926, roughness: 0.42, metalness: 0.55 } );
	const woodMat = new THREE.MeshStandardMaterial( { color: 0x8A6A4A, roughness: 0.6, metalness: 0.05 } );
	const goldMat = new THREE.MeshStandardMaterial( { color: 0xC8A879, roughness: 0.25, metalness: 0.7 } );
	const glowMat = new THREE.MeshBasicMaterial( { color: 0xFFE7C8 } );
	const glassMat = new THREE.MeshPhysicalMaterial( {
		color: 0xEFE9DE,
		roughness: 0.05,
		metalness: 0,
		transparent: true,
		opacity: small ? 0.24 : 0.14,
		transmission: small ? 0 : 0.8,
		thickness: 0.5,
		ior: 1.45,
		side: THREE.DoubleSide
	} );

	const floor = new THREE.Mesh( new THREE.PlaneGeometry( 70, 130 ), stoneMat );
	floor.rotation.x = - Math.PI / 2;
	floor.position.set( 0, 0, -8 );
	floor.receiveShadow = true;
	scene.add( floor );

	function addWall( x ) {
		const mesh = new THREE.Mesh( new THREE.BoxGeometry( 0.4, 5.4, 34 ), wallMat );
		mesh.position.set( x, 2.7, -6 );
		mesh.receiveShadow = true;
		scene.add( mesh );
	}
	addWall( -6.2 );
	addWall( 6.2 );

	const ceiling = new THREE.Mesh( new THREE.BoxGeometry( 13, 0.3, 34 ), wallMat );
	ceiling.position.set( 0, 5.5, -6 );
	scene.add( ceiling );

	for ( let i = 0; i < 15; i ++ ) {
		const slat = new THREE.Mesh( new THREE.BoxGeometry( 0.12, 0.18, 33 ), woodMat );
		slat.position.set( -5.6 + i * 0.8, 5.28, -6 );
		scene.add( slat );
	}

	/* ---------- facade + doors ---------- */
	const facadeZ = 11;

	const glassLeft = new THREE.Mesh( new THREE.BoxGeometry( 4.6, 4.4, 0.1 ), glassMat );
	glassLeft.position.set( -3.2, 2.2, facadeZ );
	scene.add( glassLeft );
	const glassRight = glassLeft.clone();
	glassRight.position.x = 3.2;
	scene.add( glassRight );

	const beam = new THREE.Mesh( new THREE.BoxGeometry( 8.6, 0.35, 0.22 ), frameMat );
	beam.position.set( 0, 4.6, facadeZ );
	scene.add( beam );

	[ -1.6, 1.6 ].forEach( function ( x ) {
		const post = new THREE.Mesh( new THREE.BoxGeometry( 0.14, 4.4, 0.14 ), frameMat );
		post.position.set( x, 2.2, facadeZ );
		scene.add( post );
	} );

	const doorPivotLeft = new THREE.Group();
	doorPivotLeft.position.set( -1.55, 0, facadeZ );
	const doorPivotRight = new THREE.Group();
	doorPivotRight.position.set( 1.55, 0, facadeZ );
	scene.add( doorPivotLeft, doorPivotRight );

	function doorPanel( pivot, direction ) {
		const panel = new THREE.Mesh( new THREE.BoxGeometry( 1.5, 3.5, 0.06 ), glassMat );
		panel.position.set( direction * 0.78, 1.8, 0 );
		pivot.add( panel );

		const handle = new THREE.Mesh( new THREE.CylinderGeometry( 0.03, 0.03, 0.9, 12 ), goldMat );
		handle.position.set( direction * 1.35, 1.7, 0.08 );
		pivot.add( handle );
	}
	doorPanel( doorPivotLeft, 1 );
	doorPanel( doorPivotRight, -1 );

	/* ---------- studio back ---------- */
	const backWall = new THREE.Mesh( new THREE.BoxGeometry( 13, 5.6, 0.4 ), wallMat );
	backWall.position.set( 0, 2.8, -23 );
	scene.add( backWall );

	const backFrame = new THREE.Mesh( new THREE.BoxGeometry( 9.6, 4.7, 0.12 ), frameMat );
	backFrame.position.set( 0, 2.4, -22.78 );
	scene.add( backFrame );

	const glowWall = new THREE.Mesh( new THREE.PlaneGeometry( 6.4, 3.9 ), glowMat );
	glowWall.position.set( 0, 2.35, -22.78 );
	scene.add( glowWall );

	const desk = new THREE.Mesh( new THREE.BoxGeometry( 4.6, 1.05, 1.2 ), woodMat );
	desk.position.set( 0, 0.52, -21.6 );
	desk.castShadow = true;
	scene.add( desk );

	const deskTop = new THREE.Mesh( new THREE.BoxGeometry( 5, 0.08, 1.4 ), stoneMat );
	deskTop.position.set( 0, 1.08, -21.6 );
	scene.add( deskTop );

	/* ---------- light ---------- */
	scene.add( new THREE.HemisphereLight( 0xFFF3DE, 0x2A251E, 0.85 ) );

	const sun = new THREE.DirectionalLight( 0xFFE2BC, 1.35 );
	sun.position.set( 16, 20, 30 );
	sun.castShadow = ! small;
	sun.shadow.mapSize.set( 1024, 1024 );
	sun.shadow.camera.far = 110;
	scene.add( sun );

	const corridorLight = new THREE.PointLight( 0xFFD7A3, 16, 32, 2 );
	corridorLight.position.set( 0, 4.5, -6 );
	scene.add( corridorLight );

	const studioGlow = new THREE.PointLight( 0xFFE0B4, 14, 28, 2 );
	studioGlow.position.set( 0, 3.6, -19 );
	scene.add( studioGlow );

	const doorGlow = new THREE.PointLight( 0xFFE9CC, 8, 18, 2 );
	doorGlow.position.set( 0, 3.2, 9 );
	scene.add( doorGlow );

	/* ---------- project boards ---------- */
	const boards = [];
	const loader = new THREE.TextureLoader();
	loader.crossOrigin = 'anonymous';
	const raycaster = new THREE.Raycaster();
	const pointer = new THREE.Vector2();

	function makeBoard( project, side, index ) {
		const group = new THREE.Group();

		const frame = new THREE.Mesh( new THREE.BoxGeometry( 2.66, 3.4, 0.1 ), frameMat );
		frame.castShadow = true;
		group.add( frame );

		const backlight = new THREE.Mesh( new THREE.PlaneGeometry( 2.5, 3.2 ), glowMat );
		backlight.position.z = 0.06;
		group.add( backlight );

		const face = new THREE.Mesh(
			new THREE.PlaneGeometry( 2.42, 3.1 ),
			new THREE.MeshStandardMaterial( { color: 0x2B251F, roughness: 0.6, metalness: 0.05 } )
		);
		face.position.z = 0.09;
		group.add( face );

		if ( project.thumb ) {
			loader.load( project.thumb, function ( texture ) {
				texture.colorSpace = THREE.SRGBColorSpace;
				face.material = new THREE.MeshStandardMaterial( { map: texture, roughness: 0.5, metalness: 0.04 } );
			} );
		}

		const rail = new THREE.Mesh( new THREE.BoxGeometry( 2.3, 0.05, 0.03 ), goldMat );
		rail.position.set( 0, -1.78, 0.1 );
		group.add( rail );

		group.position.set( side === 'left' ? -6.0 : 6.0, 2.4, 5 - index * 4.8 );
		group.rotation.y = side === 'left' ? Math.PI / 2 : - Math.PI / 2;
		group.userData.project = project;
		scene.add( group );
		boards.push( group );
	}

	function openProject( project ) {
		document.dispatchEvent( new CustomEvent( 'hanane:project', { detail: project } ) );
	}

	function buildAnchors() {
		if ( ! anchorList || anchorList.children.length ) {
			return;
		}
		boards.forEach( function ( group ) {
			const project = group.userData.project;
			const item = document.createElement( 'li' );
			const button = document.createElement( 'button' );
			button.type = 'button';
			button.textContent = project.title || '';
			button.addEventListener( 'click', function () {
				openProject( project );
			} );
			item.appendChild( button );
			anchorList.appendChild( item );
		} );
	}

	function fillBoards( payload ) {
		( payload.left || [] ).slice( 0, 3 ).forEach( function ( project, index ) {
			makeBoard( project, 'left', index );
		} );
		( payload.right || [] ).slice( 0, 3 ).forEach( function ( project, index ) {
			makeBoard( project, 'right', index );
		} );
		buildAnchors();
	}

	fetch( config.api || '/wp-json/hanane/v1/studio', { credentials: 'same-origin' } )
		.then( function ( response ) {
			if ( ! response.ok ) {
				throw new Error( 'studio feed unavailable' );
			}
			return response.json();
		} )
		.then( fillBoards )
		.catch( function () {
			/* keep the empty studio */
		} );

	/* ---------- camera path ---------- */
	const path = [
		{ at: 0.0, pos: [ 0.4, 3.4, 34 ], look: [ 0, 2.4, 4 ] },
		{ at: 0.22, pos: [ 0.2, 2.9, 23 ], look: [ 0, 2.2, 6 ] },
		{ at: 0.38, pos: [ 0, 2.2, 15 ], look: [ 0, 2.1, 2 ] },
		{ at: 0.52, pos: [ 0, 1.95, 9.4 ], look: [ 0, 2.0, -6 ] },
		{ at: 0.7, pos: [ 0, 1.85, 3 ], look: [ 0, 2.1, -12 ] },
		{ at: 0.86, pos: [ 0, 1.9, -3 ], look: [ 0, 2.2, -20 ] },
		{ at: 1.0, pos: [ 0, 2.1, -10.5 ], look: [ 0, 2.3, -26 ] }
	];

	const lookTarget = new THREE.Vector3( 0, 2.4, 4 );
	const tmpPos = new THREE.Vector3();
	const tmpLook = new THREE.Vector3();

	function samplePath( p ) {
		let i = 0;
		while ( i < path.length - 2 && p > path[ i + 1 ].at ) {
			i ++;
		}
		const a = path[ i ];
		const b = path[ i + 1 ];
		const span = Math.max( 0.0001, b.at - a.at );
		const t = Math.min( 1, Math.max( 0, ( p - a.at ) / span ) );
		const e = t * t * ( 3 - 2 * t );

		tmpPos.set(
			a.pos[ 0 ] + ( b.pos[ 0 ] - a.pos[ 0 ] ) * e,
			a.pos[ 1 ] + ( b.pos[ 1 ] - a.pos[ 1 ] ) * e,
			a.pos[ 2 ] + ( b.pos[ 2 ] - a.pos[ 2 ] ) * e
		);
		tmpLook.set(
			a.look[ 0 ] + ( b.look[ 0 ] - a.look[ 0 ] ) * e,
			a.look[ 1 ] + ( b.look[ 1 ] - a.look[ 1 ] ) * e,
			a.look[ 2 ] + ( b.look[ 2 ] - a.look[ 2 ] ) * e
		);
	}

	/* ---------- state ---------- */
	let mode = 'entrance';
	let progress = 0;
	let revealed = false;
	let visible = true;
	let dragging = false;
	let dragMoved = 0;
	let lastX = 0;
	let lastY = 0;
	let pinchStart = 0;

	const orbit = {
		theta: 0,
		phi: 0.08,
		radius: 9,
		target: new THREE.Vector3( 0, 2, -6 )
	};

	camera.position.set( 0.4, 3.4, 34 );
	camera.lookAt( lookTarget );

	function resize() {
		const width = stage.clientWidth || window.innerWidth;
		const height = stage.clientHeight || window.innerHeight;
		renderer.setSize( width, height, false );
		camera.aspect = width / Math.max( 1, height );
		camera.updateProjectionMatrix();
	}
	resize();
	window.addEventListener( 'resize', resize );

	function scrollProgress() {
		const total = Math.max( 1, section.offsetHeight - window.innerHeight );
		const passed = Math.min( total, Math.max( 0, - section.getBoundingClientRect().top ) );
		return passed / total;
	}

	/**
	 * Show the studio toolbar once the visitor has walked all the way in.
	 * Driven by the scroll position itself, not the eased render value, so it
	 * still works when the render loop is throttled.
	 *
	 * @param {number} target 0..1 scroll progress.
	 */
	function updateReveal( target ) {
		if ( target > 0.985 && ! revealed ) {
			revealed = true;
			section.classList.add( 'is-arrived' );
			if ( toolbar ) {
				toolbar.removeAttribute( 'hidden' );
			}
		} else if ( target < 0.9 && revealed ) {
			revealed = false;
			section.classList.remove( 'is-arrived' );
			if ( toolbar ) {
				toolbar.setAttribute( 'hidden', '' );
			}
		}
	}

	window.addEventListener( 'scroll', function () {
		updateReveal( scrollProgress() );
	}, { passive: true } );

	function enterExplore() {
		mode = 'explore';
		document.body.classList.add( 'studio-explore' );
		canvas.style.touchAction = 'none';
		if ( toolbar ) {
			toolbar.removeAttribute( 'hidden' );
		}
		orbit.target.set( 0, 2, - 4 );
		orbit.radius = 9;
		orbit.theta = 0;
		orbit.phi = 0.08;
		window.scrollTo( {
			top: section.offsetTop + section.offsetHeight - window.innerHeight,
			behavior: 'smooth'
		} );
	}

	function exitExplore() {
		mode = 'entrance';
		document.body.classList.remove( 'studio-explore' );
		canvas.style.touchAction = '';
		window.scrollTo( { top: section.offsetTop, behavior: 'smooth' } );
	}

	function resetView() {
		orbit.radius = 9;
		orbit.theta = 0;
		orbit.phi = 0.08;
		orbit.target.set( 0, 2, - 6 );
	}

	canvas.addEventListener( 'pointerdown', function ( event ) {
		if ( 'explore' !== mode ) {
			return;
		}
		dragging = true;
		dragMoved = 0;
		lastX = event.clientX;
		lastY = event.clientY;
		if ( canvas.setPointerCapture ) {
			canvas.setPointerCapture( event.pointerId );
		}
	} );

	canvas.addEventListener( 'pointermove', function ( event ) {
		if ( ! dragging ) {
			return;
		}
		const dx = event.clientX - lastX;
		const dy = event.clientY - lastY;
		lastX = event.clientX;
		lastY = event.clientY;
		dragMoved += Math.abs( dx ) + Math.abs( dy );
		orbit.theta -= dx * 0.005;
		orbit.phi = Math.max( - 0.25, Math.min( 0.55, orbit.phi + dy * 0.004 ) );
	} );

	canvas.addEventListener( 'pointerup', function ( event ) {
		if ( ! dragging ) {
			return;
		}
		dragging = false;
		if ( dragMoved < 6 ) {
			pickBoard( event.clientX, event.clientY );
		}
	} );

	canvas.addEventListener( 'wheel', function ( event ) {
		if ( 'explore' !== mode ) {
			return;
		}
		event.preventDefault();
		orbit.radius = Math.max( 3.4, Math.min( 20, orbit.radius + event.deltaY * 0.008 ) );
	}, { passive: false } );

	canvas.addEventListener( 'touchstart', function ( event ) {
		if ( 'explore' !== mode || event.touches.length !== 2 ) {
			return;
		}
		pinchStart = Math.hypot(
			event.touches[ 0 ].clientX - event.touches[ 1 ].clientX,
			event.touches[ 0 ].clientY - event.touches[ 1 ].clientY
		);
	}, { passive: true } );

	canvas.addEventListener( 'touchmove', function ( event ) {
		if ( 'explore' !== mode || event.touches.length !== 2 ) {
			return;
		}
		const distance = Math.hypot(
			event.touches[ 0 ].clientX - event.touches[ 1 ].clientX,
			event.touches[ 0 ].clientY - event.touches[ 1 ].clientY
		);
		if ( pinchStart ) {
			orbit.radius = Math.max( 3.4, Math.min( 20, orbit.radius - ( distance - pinchStart ) * 0.02 ) );
		}
		pinchStart = distance;
	}, { passive: true } );

	function pickBoard( x, y ) {
		const rect = canvas.getBoundingClientRect();
		pointer.x = ( ( x - rect.left ) / rect.width ) * 2 - 1;
		pointer.y = - ( ( y - rect.top ) / rect.height ) * 2 + 1;
		raycaster.setFromCamera( pointer, camera );

		const hits = raycaster.intersectObjects( boards, true );
		if ( ! hits.length ) {
			return;
		}
		let node = hits[ 0 ].object;
		while ( node && ! node.userData.project ) {
			node = node.parent;
		}
		if ( node && node.userData.project ) {
			openProject( node.userData.project );
		}
	}

	document.querySelectorAll( '[data-studio-explore]' ).forEach( function ( button ) {
		button.addEventListener( 'click', enterExplore );
	} );
	document.querySelectorAll( '[data-studio-reset]' ).forEach( function ( button ) {
		button.addEventListener( 'click', resetView );
	} );
	document.querySelectorAll( '[data-studio-back]' ).forEach( function ( button ) {
		button.addEventListener( 'click', exitExplore );
	} );

	if ( tip ) {
		tip.removeAttribute( 'hidden' );
	}

	if ( 'IntersectionObserver' in window ) {
		new IntersectionObserver( function ( entries ) {
			visible = entries[ 0 ].isIntersecting;
		} ).observe( stage );
	}

	function tick() {
		requestAnimationFrame( tick );
		if ( ! visible ) {
			return;
		}

		if ( 'entrance' === mode ) {
			const target = scrollProgress();
			progress += ( target - progress ) * 0.14;
			updateReveal( target );

			samplePath( progress );
			camera.position.lerp( tmpPos, 0.18 );
			lookTarget.lerp( tmpLook, 0.18 );
			camera.lookAt( lookTarget );
		} else {
			const r = orbit.radius;
			camera.position.set(
				orbit.target.x + r * Math.sin( orbit.theta ) * Math.cos( orbit.phi ),
				orbit.target.y + r * Math.sin( orbit.phi ) + 1.1,
				orbit.target.z + r * Math.cos( orbit.theta ) * Math.cos( orbit.phi )
			);
			camera.lookAt( orbit.target );
		}

		const open = Math.min( 1, Math.max( 0, ( progress - 0.34 ) / 0.22 ) );
		doorPivotLeft.rotation.y = - open * 1.32;
		doorPivotRight.rotation.y = open * 1.32;

		renderer.render( scene, camera );
	}

	section.classList.add( 'is-ready' );
	updateReveal( scrollProgress() );
	tick();
}
