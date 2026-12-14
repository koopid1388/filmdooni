import { useEffect, useRef } from 'react';
import type { CSSProperties } from 'react';
import { hero, site, videoSection } from '../data/content';
import { projects, type Project } from '../data/projects';
import { ArrowLeft, Play, Sparkle } from './Icons';

const clamp01 = (value: number) => Math.min(1, Math.max(0, value));

/** Smooth 0 → 1 ramp between two scroll points. */
const smooth = (start: number, end: number, value: number) => {
  const t = clamp01((value - start) / (end - start));
  return t * t * (3 - 2 * t);
};

/* ------------------------------------------------------------------
   Hallway geometry. Boards are built from the gallery data, so adding
   or removing a project in `data/projects.ts` changes the hallway too.
------------------------------------------------------------------ */
const PAIRS = 10;
const BOARD_GAP = 320;
const FIRST_Z = -620;
const EXIT_GAP = 400;

const boardProjects = (() => {
  const step = Math.max(1, Math.round(projects.length / (PAIRS * 2)));
  return projects.filter((_, index) => index % step === 0).slice(0, PAIRS * 2);
})();

const pairCount = Math.ceil(boardProjects.length / 2);
const VIDEO_Z = FIRST_Z - pairCount * BOARD_GAP - EXIT_GAP;
const TRAVEL = Math.abs(VIDEO_Z) - 420;

const BOARD_Y = [-46, 34, -72, 58, -24, 48, -60, 30];

const boards = boardProjects.map((project, index) => ({
  project,
  slide: project.slides[0],
  side: index % 2 === 0 ? -1 : 1,
  y: BOARD_Y[index % BOARD_Y.length],
  z: FIRST_Z - Math.floor(index / 2) * BOARD_GAP,
}));

const miniWork = [
  boardProjects[0],
  boardProjects[Math.floor(boardProjects.length / 2)],
  boardProjects[boardProjects.length - 1],
].filter((project): project is Project => Boolean(project));

const showreel = videoSection.items.find((item) => item.src);

export default function LaptopJourney() {
  const sectionRef = useRef<HTMLElement | null>(null);
  const stageRef = useRef<HTMLDivElement | null>(null);
  const laptopRef = useRef<HTMLDivElement | null>(null);
  const screenRef = useRef<HTMLDivElement | null>(null);
  const gateRef = useRef<HTMLDivElement | null>(null);
  const videoRef = useRef<HTMLDivElement | null>(null);
  const boardRefs = useRef<Array<HTMLDivElement | null>>([]);

  useEffect(() => {
    const section = sectionRef.current;
    const stage = stageRef.current;
    const laptop = laptopRef.current;
    const screen = screenRef.current;
    if (!section || !stage || !laptop || !screen) return;

    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
      section.classList.add('is-static');
      return;
    }

    let sectionTop = 0;
    let travel = 1;
    let frame = 0;

    /** Layout offset that ignores any transform currently applied. */
    const offsetIn = (element: HTMLElement, root: HTMLElement) => {
      let x = 0;
      let y = 0;
      let node: HTMLElement | null = element;
      while (node && node !== root) {
        x += node.offsetLeft;
        y += node.offsetTop;
        node = node.offsetParent as HTMLElement | null;
      }
      return { x, y };
    };

    const measure = () => {
      sectionTop = section.getBoundingClientRect().top + window.scrollY;
      travel = Math.max(1, section.offsetHeight - window.innerHeight);

      const viewportW = window.innerWidth;
      const viewportH = window.innerHeight;
      const screenOffset = offsetIn(screen, stage);
      const laptopOffset = offsetIn(laptop, stage);
      const screenW = screen.offsetWidth;
      const screenH = screen.offsetHeight;
      if (!screenW || !screenH) return;

      section.style.setProperty('--origin-x', `${screenOffset.x - laptopOffset.x + screenW / 2}px`);
      section.style.setProperty('--origin-y', `${screenOffset.y - laptopOffset.y + screenH / 2}px`);
      section.style.setProperty('--enter-dx', `${viewportW / 2 - (screenOffset.x + screenW / 2)}px`);
      section.style.setProperty('--enter-dy', `${viewportH / 2 - (screenOffset.y + screenH / 2)}px`);
      section.style.setProperty(
        '--enter-scale',
        String(Math.max(viewportW / screenW, viewportH / screenH) * 1.1),
      );
    };

    const render = () => {
      frame = 0;
      const p = clamp01((window.scrollY - sectionTop) / travel);

      const enter = smooth(0.15, 0.31, p);
      const copy = 1 - smooth(0.08, 0.2, p);
      const hallIn = smooth(0.29, 0.37, p);
      const hallOut = smooth(0.965, 1, p);
      const flash = clamp01(1 - Math.abs(p - 0.315) / 0.035);
      const cam = smooth(0.35, 0.86, p) * TRAVEL;

      section.style.setProperty('--p', p.toFixed(4));
      section.style.setProperty('--enter', enter.toFixed(4));
      section.style.setProperty('--copy', copy.toFixed(4));
      section.style.setProperty('--desk', (1 - hallIn).toFixed(4));
      section.style.setProperty('--hall', (hallIn * (1 - hallOut)).toFixed(4));
      section.style.setProperty('--flash', flash.toFixed(4));
      section.style.setProperty('--cam', `${cam.toFixed(1)}px`);

      const exiting = p > 0.9;
      if (section.dataset.exit !== String(exiting)) section.dataset.exit = String(exiting);

      const gate = gateRef.current;
      if (gate) {
        const gateZ = -1400 + cam;
        gate.style.setProperty('--z', `${gateZ.toFixed(1)}px`);
        gate.style.opacity = clamp01((-gateZ - 500) / 500).toFixed(3);
      }

      const video = videoRef.current;
      if (video) video.style.setProperty('--z', `${(VIDEO_Z + cam).toFixed(1)}px`);

      for (let index = 0; index < boards.length; index += 1) {
        const element = boardRefs.current[index];
        if (!element) continue;
        const z = boards[index].z + cam;
        const near = clamp01((60 - z) / 200);
        const far = clamp01((z + 4400) / 700);
        element.style.setProperty('--z', `${z.toFixed(1)}px`);
        element.style.opacity = (near * far).toFixed(3);
      }
    };

    const onScroll = () => {
      if (!frame) frame = requestAnimationFrame(render);
    };

    const onResize = () => {
      measure();
      onScroll();
    };

    measure();
    render();

    window.addEventListener('scroll', onScroll, { passive: true });
    window.addEventListener('resize', onResize);
    return () => {
      window.removeEventListener('scroll', onScroll);
      window.removeEventListener('resize', onResize);
      if (frame) cancelAnimationFrame(frame);
    };
  }, []);

  return (
    <section className="entry" id="home" ref={sectionRef}>
      <div className="entry__sticky" ref={stageRef}>
        <div className="entry__desk">
          <div className="entry__copy">
            <p className="entry__badge">
              <span className="entry__badge-dot" aria-hidden="true" />
              {hero.badge}
            </p>

            <h1 className="entry__title">
              <span>{hero.titleLead}</span>
              <span>
                {hero.titleMiddle}{' '}
                <em className="entry__accent">{hero.titleAccent}</em>
              </span>
            </h1>

            <p className="entry__lead">{hero.lead}</p>

            <div className="entry__actions">
              <a className="btn btn--primary" href="#work">
                {hero.primaryCta}
                <ArrowLeft className="btn__icon" />
              </a>
              <a className="btn btn--soft" href="#contact">
                {hero.secondaryCta}
              </a>
            </div>

            <dl className="entry__stats">
              {hero.stats.map((stat) => (
                <div className="entry__stat" key={stat.label}>
                  <dt>{stat.label}</dt>
                  <dd>{stat.value}</dd>
                </div>
              ))}
            </dl>
          </div>

          <div className="entry__laptop" ref={laptopRef}>
            <div className="laptop">
              <div className="laptop__lid">
                <div className="laptop__screen" ref={screenRef}>
                  <div className="mini">
                    <div className="mini__bar">
                      <span />
                      <span />
                      <span />
                      <i className="mini__url">hananeh.design</i>
                    </div>
                    <div className="mini__body">
                      <span className="mini__eyebrow">
                        <Sparkle />
                        PORTFOLIO
                      </span>
                      <strong className="mini__name">{site.name}</strong>
                      <span className="mini__role">{site.role}</span>
                      <div className="mini__thumbs">
                        {miniWork.map((project) => (
                          <img
                            key={project.id}
                            src={project.slides[0].src}
                            alt=""
                            width={project.slides[0].w}
                            height={project.slides[0].h}
                            loading="eager"
                          />
                        ))}
                      </div>
                      <span className="mini__hint">اسکرول کنید تا وارد شوید</span>
                    </div>
                  </div>
                </div>
              </div>
              <div className="laptop__base">
                <span className="laptop__notch" />
              </div>
              <span className="laptop__glow" aria-hidden="true" />
            </div>
          </div>
        </div>

        <div className="entry__hall" aria-hidden="true">
          <span className="hall__bg" />
          <span className="hall__ceiling" />
          <span className="hall__wall hall__wall--start" />
          <span className="hall__wall hall__wall--end" />
          <span className="hall__floor" />

          <div className="hall__scene">
            <div className="hall__gate" ref={gateRef}>
              <span className="hall__gate-eyebrow">گالری نمونه‌کارها</span>
              <strong className="hall__gate-title">{site.name}</strong>
            </div>

            {boards.map((board, index) => (
              <div
                key={`${board.project.id}-${index}`}
                className="hall__board"
                ref={(node) => {
                  boardRefs.current[index] = node;
                }}
                style={
                  {
                    '--side': board.side,
                    '--y': `${board.y}px`,
                    '--z': `${board.z}px`,
                  } as CSSProperties
                }
              >
                <span className="hall__frame">
                  <img
                    src={board.slide.src}
                    alt=""
                    width={board.slide.w}
                    height={board.slide.h}
                    loading={index < 4 ? 'eager' : 'lazy'}
                    decoding="async"
                  />
                </span>
                <span className="hall__plate">
                  <span>{board.project.categoryLabel}</span>
                  <strong>{board.project.title}</strong>
                </span>
              </div>
            ))}

            <div
              className="hall__video"
              ref={videoRef}
              style={{ '--z': `${VIDEO_Z}px` } as CSSProperties}
            >
              {showreel ? (
                <video
                  className="hall__video-media"
                  src={showreel.src}
                  poster={showreel.poster}
                  muted
                  playsInline
                  preload="metadata"
                />
              ) : (
                <span className="hall__video-placeholder">
                  <span className="hall__video-tag">MOTION · ویدیوها</span>
                  <strong className="hall__video-title">{videoSection.title}</strong>
                  <span className="hall__video-play">
                    <Play />
                  </span>
                  <span className="hall__video-note">نمونه‌های ویدیویی به‌زودی اینجا نمایش داده می‌شوند</span>
                </span>
              )}
            </div>
          </div>

          <span className="hall__vignette" />
        </div>

        <span className="entry__flash" aria-hidden="true" />

        <div className="entry__hud">
          <span className="entry__hint">برای ورود به لپ‌تاپ اسکرول کنید</span>
          <span className="entry__rail">
            <span className="entry__rail-fill" />
          </span>
        </div>

        <div className="entry__exit">
          <a className="btn btn--primary" href="#about">
            ورود به سایت
            <ArrowLeft className="btn__icon" />
          </a>
        </div>
      </div>
    </section>
  );
}
