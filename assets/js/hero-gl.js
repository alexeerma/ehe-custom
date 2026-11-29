/*
 * Hero dandelion: the seed's fibres bend in occasional gusts of wind (WebGL), drawn over the prototype's
 * hero background. Flower and wind logic come from the client's reference site; only the fibre layer is
 * animated here (flower-fibers.jpg, light on black, screen-blended). The seed + stem are a static
 * multiply layer (flower-seed.jpg). Coordinates are in the reference photo's pixels (2528 x 1696);
 * the flower box shows the crop VIEW of it.
 * Desktop only (>= 901px), off with prefers-reduced-motion, paused while the hero is off screen.
 */
(() => {
	'use strict';
	const cv = document.querySelector('.ehc-hero__gl');
	if (!cv || !matchMedia('(min-width:901px)').matches || matchMedia('(prefers-reduced-motion: reduce)').matches) return;
	const hero = cv.closest('.ehc-hero');
	const box = cv.closest('.ehc-hero__flower');
	const VIEW = [600, 40, 1200, 900]; // crop of the reference photo shown in the flower box (must match the CSS)
	const gl = cv.getContext('webgl', { premultipliedAlpha: false });
	if (!gl) return;

	const CX = 1251, CY = 651, R = 370;
	const BEND = 105, BASE = 0.03; // fibre-tip bend in source pixels
	const STEM = Math.atan2(880 - 651, 1700 - 1251);

	const vs = 'attribute vec2 p;varying vec2 v;void main(){v=p*.5+.5;v.y=1.-v.y;gl_Position=vec4(p,0,1);}';
	const fs = `precision highp float;varying vec2 v;uniform sampler2D ftex;uniform vec4 view;uniform float t;uniform vec2 wind;
const vec2 C=vec2(${CX}.,${CY}.);const float R=${R}.;const vec4 FB=vec4(651.,51.,1200.,1200.);
vec2 disp(vec2 d){
  float rn=length(d)/R;float ang=atan(d.y,d.x);
  float w=smoothstep(.06,.3,rn)*(1.-smoothstep(.95,1.55,rn));
  float da=abs(mod(ang-${STEM.toFixed(4)}+3.14159,6.28318)-3.14159);
  w*=smoothstep(.16,.42,da);
  w*=1.-smoothstep(95.,165.,d.y);
  vec2 bend=wind*pow(rn,2.5);
  float base=${BASE}*pow(rn,1.25)*(sin(t*.55-rn*1.6)+.5*sin(t*.97+ang*2.));
  return (bend+vec2(-d.y,d.x)*base)*w;
}
void main(){
  vec2 px=view.xy+v*view.zw;
  vec2 fu=(px-disp(px-C)-FB.xy)/FB.zw;
  vec3 fib=texture2D(ftex,fu).rgb*step(0.,fu.x)*step(0.,fu.y)*step(fu.x,1.)*step(fu.y,1.);
  gl_FragColor=vec4(fib,1.);
}`;

	const sh = (type, src) => { const o = gl.createShader(type); gl.shaderSource(o, src); gl.compileShader(o); return o; };
	const pr = gl.createProgram();
	gl.attachShader(pr, sh(gl.VERTEX_SHADER, vs));
	gl.attachShader(pr, sh(gl.FRAGMENT_SHADER, fs));
	gl.linkProgram(pr);
	if (!gl.getProgramParameter(pr, gl.LINK_STATUS)) return;
	gl.useProgram(pr);
	gl.bindBuffer(gl.ARRAY_BUFFER, gl.createBuffer());
	gl.bufferData(gl.ARRAY_BUFFER, new Float32Array([-1, -1, 1, -1, -1, 1, 1, 1]), gl.STATIC_DRAW);
	const loc = gl.getAttribLocation(pr, 'p');
	gl.enableVertexAttribArray(loc);
	gl.vertexAttribPointer(loc, 2, gl.FLOAT, false, 0, 0);
	const uView = gl.getUniformLocation(pr, 'view');
	const uT = gl.getUniformLocation(pr, 't');
	const uWind = gl.getUniformLocation(pr, 'wind');
	gl.uniform1i(gl.getUniformLocation(pr, 'ftex'), 0);
	const fimg = box.querySelector('.ehc-hero__fibers'); // the static fibre layer doubles as the texture

	// Gusts at random intervals; fibres follow a soft spring.
	const rnd = (a, b) => a + Math.random() * (b - a);
	let gust = null, nextGust = 1.5, last = null;
	const pos = { x: 0, y: 0 }, vel = { x: 0, y: 0 }, K = 9, DAMP = 4.2;
	const force = (t) => {
		if (!gust && t >= nextGust) {
			const a = Math.PI + rnd(-0.35, 0.35);
			gust = { t0: t, rise: rnd(2, 3), hold: rnd(0.6, 1.4), fall: rnd(3, 4.5), p: rnd(0.7, 1), dx: Math.cos(a), dy: Math.sin(a) * 0.6 };
		}
		if (!gust) return [0, 0];
		const s = t - gust.t0, e = gust.rise + gust.hold + gust.fall;
		if (s >= e) { gust = null; nextGust = t + rnd(1.5, 3.5); return [0, 0]; }
		const ss = (x) => x * x * (3 - 2 * x);
		const f = s < gust.rise ? ss(s / gust.rise) : s < gust.rise + gust.hold ? 1 : 1 - ss((s - gust.rise - gust.hold) / gust.fall);
		const m = f * gust.p * BEND;
		return [gust.dx * m, gust.dy * m];
	};

	let visible = true, running = false;
	const texture = (unit, source) => {
		gl.activeTexture(gl.TEXTURE0 + unit);
		gl.bindTexture(gl.TEXTURE_2D, gl.createTexture());
		[gl.TEXTURE_MIN_FILTER, gl.TEXTURE_MAG_FILTER].forEach((k) => gl.texParameteri(gl.TEXTURE_2D, k, gl.LINEAR));
		[gl.TEXTURE_WRAP_S, gl.TEXTURE_WRAP_T].forEach((k) => gl.texParameteri(gl.TEXTURE_2D, k, gl.CLAMP_TO_EDGE));
		gl.texImage2D(gl.TEXTURE_2D, 0, gl.RGB, gl.RGB, gl.UNSIGNED_BYTE, source);
	};
	const frame = (ms) => {
		if (!visible) { running = false; return; }
		running = true;
		const t = ms / 1000, dt = last === null ? 0 : Math.min(t - last, 0.05);
		last = t;
		const [fx, fy] = force(t);
		vel.x += (K * (fx - pos.x) - DAMP * vel.x) * dt;
		vel.y += (K * (fy - pos.y) - DAMP * vel.y) * dt;
		pos.x += vel.x * dt;
		pos.y += vel.y * dt;
		const dpr = Math.min(devicePixelRatio || 1, 2);
		const w = Math.round(cv.clientWidth * dpr), h = Math.round(cv.clientHeight * dpr);
		if (cv.width !== w || cv.height !== h) { cv.width = w; cv.height = h; gl.viewport(0, 0, w, h); }
		gl.uniform4f(uView, VIEW[0], VIEW[1], VIEW[2], VIEW[3]);
		gl.uniform1f(uT, t);
		gl.uniform2f(uWind, pos.x, pos.y);
		gl.drawArrays(gl.TRIANGLE_STRIP, 0, 4);
		requestAnimationFrame(frame);
	};
	const start = () => {
		texture(0, fimg);
		running = true;
		requestAnimationFrame(frame);
		new IntersectionObserver((e) => {
			visible = e[0].isIntersecting;
			if (visible && !running) { running = true; last = null; requestAnimationFrame(frame); }
		}).observe(hero);
		requestAnimationFrame(() => box.classList.add('is-gl'));
	};
	(fimg.complete && fimg.naturalWidth ? Promise.resolve() : new Promise((r) => fimg.addEventListener('load', r))).then(start);
})();
