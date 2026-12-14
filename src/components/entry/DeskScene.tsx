import type { Ref } from 'react';
import { site } from '../../data/content';

type DeskSceneProps = {
  laptopRef: Ref<HTMLDivElement>;
  screenRef: Ref<HTMLDivElement>;
};

/** Dried baby's-breath in the vase: a handful of stems with tiny blooms. */
const STEMS = [
  'M62 176 C 58 130 48 102 38 64',
  'M62 176 C 64 128 72 96 84 52',
  'M62 176 C 61 122 60 92 60 42',
  'M61 176 C 55 130 42 106 26 74',
  'M62 176 C 68 128 82 108 98 80',
];

const BLOOMS = [
  [38, 62],
  [30, 74],
  [45, 55],
  [84, 50],
  [92, 62],
  [76, 44],
  [60, 40],
  [52, 46],
  [26, 72],
  [18, 82],
  [98, 78],
  [106, 88],
];

/** The first screen of the site: the desk from the reference video. */
export default function DeskScene({ laptopRef, screenRef }: DeskSceneProps) {
  return (
    <div className="desk" aria-hidden="true">
      <span className="desk__wall" />
      <span className="desk__table" />
      <span className="desk__gobo" />

      <span className="desk__vase">
        <svg className="desk__flowers" viewBox="0 0 124 180" fill="none">
          <g stroke="#b6a381" strokeWidth="1.5" strokeLinecap="round">
            {STEMS.map((d) => (
              <path key={d} d={d} />
            ))}
          </g>
          <g fill="#fbf6ec">
            {BLOOMS.map(([cx, cy]) => (
              <circle key={`${cx}-${cy}`} cx={cx} cy={cy} r="3.4" />
            ))}
          </g>
          <g fill="#e9dcc4">
            {BLOOMS.slice(0, 6).map(([cx, cy]) => (
              <circle key={`b-${cx}-${cy}`} cx={cx + 3} cy={cy + 3} r="1.6" />
            ))}
          </g>
        </svg>
        <span className="desk__vase-body" />
      </span>

      <span className="desk__mug">
        <span className="desk__coaster" />
        <span className="desk__mug-handle" />
        <span className="desk__mug-body" />
        <span className="desk__mug-top" />
      </span>

      <span className="desk__phone">
        <span className="desk__phone-screen" />
      </span>

      <span className="desk__pad">
        <span className="desk__pad-lines" />
        <span className="desk__pen" />
      </span>

      <div className="desk__laptop" ref={laptopRef}>
        <div className="laptop">
          <div className="laptop__lid">
            <div className="laptop__screen" ref={screenRef}>
              <div className="mini">
                <svg className="mini__wave" viewBox="0 0 320 200" preserveAspectRatio="none">
                  <g stroke="#e5d5ba" strokeWidth="26" fill="none" strokeLinecap="round">
                    <path d="M-30 148 C 40 88 112 190 182 128 S 300 48 362 98" />
                    <path d="M-30 108 C 52 48 122 148 192 88 S 312 8 372 58" />
                    <path d="M-30 190 C 62 140 142 220 222 158 S 332 108 382 148" />
                    <path d="M-30 66 C 62 16 152 88 232 38 S 342 -12 392 28" />
                  </g>
                </svg>
                <span className="mini__body">
                  <span className="mini__eyebrow">PORTFOLIO</span>
                  <strong className="mini__name">{site.name}</strong>
                  <span className="mini__role">{site.role}</span>
                  <span className="mini__hint">اسکرول کنید تا وارد شوید</span>
                </span>
              </div>
            </div>
          </div>
          <div className="laptop__base">
            <span className="laptop__notch" />
          </div>
          <span className="laptop__glow" />
        </div>
      </div>
    </div>
  );
}
