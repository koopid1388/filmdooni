import type { SVGProps } from 'react';
import type { ServiceIcon } from '../data/content';

const base = (props: SVGProps<SVGSVGElement>) => ({
  xmlns: 'http://www.w3.org/2000/svg',
  viewBox: '0 0 24 24',
  fill: 'none',
  stroke: 'currentColor',
  strokeWidth: 1.6,
  strokeLinecap: 'round' as const,
  strokeLinejoin: 'round' as const,
  'aria-hidden': true,
  ...props,
});

export const ArrowLeft = (props: SVGProps<SVGSVGElement>) => (
  <svg {...base(props)}>
    <path d="M19 12H5" />
    <path d="m11 6-6 6 6 6" />
  </svg>
);

export const ArrowRight = (props: SVGProps<SVGSVGElement>) => (
  <svg {...base(props)}>
    <path d="M5 12h14" />
    <path d="m13 6 6 6-6 6" />
  </svg>
);

export const ChevronLeft = (props: SVGProps<SVGSVGElement>) => (
  <svg {...base(props)}>
    <path d="m14 6-6 6 6 6" />
  </svg>
);

export const ChevronRight = (props: SVGProps<SVGSVGElement>) => (
  <svg {...base(props)}>
    <path d="m10 6 6 6-6 6" />
  </svg>
);

export const Close = (props: SVGProps<SVGSVGElement>) => (
  <svg {...base(props)}>
    <path d="m6 6 12 12M18 6 6 18" />
  </svg>
);

export const Expand = (props: SVGProps<SVGSVGElement>) => (
  <svg {...base(props)}>
    <path d="M9 4H4v5M15 4h5v5M9 20H4v-5M20 15v5h-5" />
  </svg>
);

export const Play = (props: SVGProps<SVGSVGElement>) => (
  <svg {...base(props)} fill="currentColor" stroke="none">
    <path d="M9 6.5a1 1 0 0 1 1.53-.85l8 5.5a1 1 0 0 1 0 1.7l-8 5.5A1 1 0 0 1 9 17.5z" />
  </svg>
);

export const Telegram = (props: SVGProps<SVGSVGElement>) => (
  <svg {...base(props)} strokeWidth={1.5}>
    <path d="M21 4.5 2.9 11.2c-.9.34-.87 1.64.05 1.93l4.4 1.4 1.7 5.2c.25.76 1.24.94 1.74.32l2.36-2.9 4.3 3.16c.7.51 1.7.13 1.88-.72L21.9 5.6c.2-.9-.7-1.55-1.55-1.2Z" />
    <path d="m7.35 14.53 9.9-6.9-7.9 7.3" />
  </svg>
);

export const Mail = (props: SVGProps<SVGSVGElement>) => (
  <svg {...base(props)}>
    <rect x="3" y="5" width="18" height="14" rx="4" />
    <path d="m4.5 8 6.4 4.5a2 2 0 0 0 2.2 0L19.5 8" />
  </svg>
);

export const Sparkle = (props: SVGProps<SVGSVGElement>) => (
  <svg {...base(props)} fill="currentColor" stroke="none">
    <path d="M12 3.2c.4 4.1 2.7 6.4 6.8 6.8-4.1.4-6.4 2.7-6.8 6.8-.4-4.1-2.7-6.4-6.8-6.8 4.1-.4 6.4-2.7 6.8-6.8Z" />
  </svg>
);

const glyphProps = {
  viewBox: '0 0 48 48',
  fill: 'none',
  stroke: 'currentColor',
  strokeWidth: 1.7,
  strokeLinecap: 'round' as const,
  strokeLinejoin: 'round' as const,
  'aria-hidden': true,
};

const glyphs: Record<ServiceIcon, JSX.Element> = {
  graphic: (
    <>
      <rect x="8" y="8" width="24" height="24" rx="7" />
      <path d="M16 32h18a6 6 0 0 0 6-6V14" />
      <circle cx="18" cy="18" r="4" />
    </>
  ),
  social: (
    <>
      <path d="M12 9h20a5 5 0 0 1 5 5v9a5 5 0 0 1-5 5H22l-8 7v-7h-2a5 5 0 0 1-5-5v-9a5 5 0 0 1 5-5Z" />
      <path d="M22 22c2.6-2.6 6.4-.9 6.4 2.1 0 2.7-4 5.1-6.4 6.9-2.4-1.8-6.4-4.2-6.4-6.9 0-3 3.8-4.7 6.4-2.1Z" />
    </>
  ),
  identity: (
    <>
      <circle cx="19" cy="19" r="10" />
      <circle cx="30" cy="29" r="10" />
      <path d="M19 9v20M9 19h20" opacity=".45" />
    </>
  ),
  logo: (
    <>
      <path d="m24 7 13 9.5-5 15.5H16L11 16.5 24 7Z" />
      <path d="m24 17 3.6 2.6-1.4 4.4h-4.4L20.4 19.6 24 17Z" />
    </>
  ),
  banner: (
    <>
      <rect x="5" y="11" width="30" height="18" rx="5" />
      <path d="M35 17h5a3 3 0 0 1 3 3v0a3 3 0 0 1-3 3h-5" />
      <path d="M11 18h10M11 23h6" />
    </>
  ),
  video: (
    <>
      <rect x="6" y="10" width="26" height="20" rx="6" />
      <path d="m21 16 7 4-7 4z" />
      <path d="M36 17v14M41 15v18" />
    </>
  ),
  adVideo: (
    <>
      <rect x="7" y="12" width="34" height="24" rx="8" />
      <path d="m21 19 10 5-10 5z" />
      <path d="M14 7.5 17 4M34 7.5 31 4" />
    </>
  ),
  card: (
    <>
      <rect x="7" y="14" width="34" height="22" rx="6" />
      <path d="M7 21h34" />
      <path d="M13 29h9M13 33h5" />
      <circle cx="34" cy="30" r="4" />
    </>
  ),
};

export const ServiceGlyph = ({ name }: { name: ServiceIcon }) => (
  <svg {...glyphProps}>{glyphs[name]}</svg>
);
