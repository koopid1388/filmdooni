import type { CSSProperties } from 'react';
import { videoSection } from '../../data/content';
import { projects } from '../../data/projects';
import { Play } from '../Icons';

/* ------------------------------------------------------------------
   The gallery hallway: a barrel-vaulted corridor with framed work
   hanging flat on both walls, each lit by a brass picture light.
   Every element carries its own depth; the camera travels with --cam.
------------------------------------------------------------------ */
const WALL_X = 424;
const BAY = 620;
const FRAME_W = 380;
const FRAME_Y = -40;
const FRAME_COUNT = 6;
const FRAME_START = -310;

const RIBS = Array.from({ length: 9 }, (_, index) => 620 - index * BAY);
const BAYS = Array.from({ length: 4 }, (_, index) => -index * 1240);
const SCONCES = [
  { z: -620, side: -1 },
  { z: -620, side: 1 },
  { z: -3100, side: -1 },
  { z: -3100, side: 1 },
];

const picked = (() => {
  const total = FRAME_COUNT * 2;
  const step = Math.max(1, Math.floor(projects.length / total));
  return projects.filter((_, index) => index % step === 0).slice(0, total);
})();

const frames = picked.map((project, index) => {
  const side = index < FRAME_COUNT ? -1 : 1;
  const slot = index % FRAME_COUNT;
  const slide = project.slides[0];
  return {
    project,
    slide,
    side,
    z: FRAME_START - slot * BAY,
    height: Math.round(Math.min(560, Math.max(330, FRAME_W * (slide.h / slide.w)))),
  };
});

const SCREEN_Z = -4380;
const BACK_Z = -4400;
const showreel = videoSection.items.find((item) => item.src);

const box = (vars: Record<string, string>): CSSProperties => vars as CSSProperties;

export default function GalleryHall() {
  return (
    <div className="hall" aria-hidden="true">
      <span className="hall__air" />

      <div className="hall__scene">
        <div className="hall__world">
          {BAYS.map((z) => (
            <span
              key={`bay-l-${z}`}
              className="hall__obj hall__bay"
              style={box({ '--x': `${-WALL_X - 6}px`, '--y': '-250px', '--z': `${z}px`, '--ry': '90deg' })}
            />
          ))}
          {BAYS.map((z) => (
            <span
              key={`bay-r-${z}`}
              className="hall__obj hall__bay"
              style={box({ '--x': `${WALL_X + 6}px`, '--y': '-250px', '--z': `${z}px`, '--ry': '-90deg' })}
            />
          ))}

          {BAYS.map((z) => (
            <span
              key={`floor-${z}`}
              className="hall__obj hall__floor"
              style={box({ '--z': `${z}px` })}
            />
          ))}

          {RIBS.map((z) => (
            <span key={`rib-${z}`} className="hall__obj hall__rib" style={box({ '--z': `${z}px`, '--y': '-260px' })} />
          ))}

          {SCONCES.map((sconce) => (
            <span
              key={`sconce-${sconce.z}-${sconce.side}`}
              className="hall__obj hall__sconce"
              style={box({
                '--x': `${sconce.side * (WALL_X - 4)}px`,
                '--y': '-210px',
                '--z': `${sconce.z}px`,
                '--ry': sconce.side < 0 ? '90deg' : '-90deg',
              })}
            />
          ))}

          {frames.map((frame, index) => (
            <div
              key={`${frame.project.id}-${frame.side}`}
              className="hall__obj hall__frame"
              style={box({
                '--x': `${frame.side * WALL_X}px`,
                '--y': `${FRAME_Y}px`,
                '--z': `${frame.z}px`,
                '--ry': frame.side < 0 ? '90deg' : '-90deg',
                '--h': `${frame.height}px`,
              })}
            >
              <span className="hall__lamp" />
              <span className="hall__art">
                <img
                  src={frame.slide.src}
                  alt=""
                  width={frame.slide.w}
                  height={frame.slide.h}
                  loading={index < 6 ? 'eager' : 'lazy'}
                  decoding="async"
                />
              </span>
              <span className="hall__plate">{frame.project.title}</span>
            </div>
          ))}

          <span className="hall__obj hall__back" style={box({ '--z': `${BACK_Z}px`, '--y': '-250px' })} />

          <div className="hall__obj hall__screen" style={box({ '--z': `${SCREEN_Z}px`, '--y': `${FRAME_Y}px` })}>
            {showreel ? (
              <video
                className="hall__video"
                src={showreel.src}
                poster={showreel.poster}
                muted
                playsInline
                preload="metadata"
              />
            ) : (
              <span className="hall__placeholder">
                <span className="hall__tag">MOTION · ویدیوها</span>
                <strong className="hall__title">{videoSection.title}</strong>
                <span className="hall__play">
                  <Play />
                </span>
                <span className="hall__note">نمونه‌های ویدیویی به‌زودی اینجا نمایش داده می‌شوند</span>
              </span>
            )}
          </div>
        </div>
      </div>

      <span className="hall__glow" />
      <span className="hall__vignette" />
    </div>
  );
}
