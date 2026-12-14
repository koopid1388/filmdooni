import { useEffect, useRef } from 'react';
import { site } from '../data/content';
import DeskScene from './entry/DeskScene';
import GalleryHall from './entry/GalleryHall';
import { ArrowLeft } from './Icons';

const clamp01 = (value: number) => Math.min(1, Math.max(0, value));

/** Smooth 0 → 1 ramp between two scroll points. */
const smooth = (start: number, end: number, value: number) => {
  const t = clamp01((value - start) / (end - start));
  return t * t * (3 - 2 * t);
};

/** How far the camera walks down the hallway, in 3D units. */
const TRAVEL = 3700;

export default function LaptopJourney() {
  const sectionRef = useRef<HTMLElement | null>(null);
  const stageRef = useRef<HTMLDivElement | null>(null);
  const laptopRef = useRef<HTMLDivElement | null>(null);
  const screenRef = useRef<HTMLDivElement | null>(null);

  useEffect(() => {
    const section = sectionRef.current;
    const stage = stageRef.current;
    const laptop = laptopRef.current;
    const screen = screenRef.current;
    if (!section || !stage || !laptop || !screen) return;

    const root = document.documentElement;

    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
      section.classList.add('is-static');
      return;
    }

    let sectionTop = 0;
    let travel = 1;
    let frame = 0;

    /** Layout offset that ignores any transform currently applied. */
    const offsetIn = (element: HTMLElement, container: HTMLElement) => {
      let x = 0;
      let y = 0;
      let node: HTMLElement | null = element;
      while (node && node !== container) {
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
        String(Math.max(viewportW / screenW, viewportH / screenH) * 1.08),
      );
      section.style.setProperty(
        '--hw',
        String(Math.min(1, Math.max(0.62, viewportW / 1240))),
      );
    };

    const render = () => {
      frame = 0;
      const p = clamp01((window.scrollY - sectionTop) / travel);

      const enter = smooth(0.05, 0.25, p);
      const desk = 1 - smooth(0.24, 0.31, p);
      const hall = smooth(0.235, 0.31, p);
      const flash = clamp01(1 - Math.abs(p - 0.275) / 0.03);
      const cam = smooth(0.31, 0.9, p) * TRAVEL;

      section.style.setProperty('--p', p.toFixed(4));
      section.style.setProperty('--enter', enter.toFixed(4));
      section.style.setProperty('--desk', desk.toFixed(4));
      section.style.setProperty('--hall', hall.toFixed(4));
      section.style.setProperty('--flash', flash.toFixed(4));
      section.style.setProperty('--cam', `${cam.toFixed(1)}px`);

      const exiting = p > 0.9;
      if (section.dataset.exit !== String(exiting)) section.dataset.exit = String(exiting);

      const chrome = p < 0.94 ? 'on' : 'off';
      if (root.dataset.entry !== chrome) root.dataset.entry = chrome;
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
      delete root.dataset.entry;
    };
  }, []);

  return (
    <section className="entry" id="home" ref={sectionRef}>
      <h1 className="sr-only">
        {site.name} — {site.role}
      </h1>

      <div className="entry__sticky" ref={stageRef}>
        <DeskScene laptopRef={laptopRef} screenRef={screenRef} />
        <GalleryHall />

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
