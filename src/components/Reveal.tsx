import type { CSSProperties, ReactNode, Ref } from 'react';
import { useReveal } from '../lib/hooks';
import { cx } from '../lib/utils';

type RevealProps = {
  children: ReactNode;
  className?: string;
  delay?: number;
  as?: 'div' | 'p' | 'li' | 'article' | 'figure' | 'header' | 'span';
  style?: CSSProperties;
};

/** Wraps content in a scroll-triggered fade-up (disabled by prefers-reduced-motion). */
export const Reveal = ({ children, className, delay = 0, as = 'div', style }: RevealProps) => {
  const ref = useReveal<HTMLElement>();
  // The cast keeps the polymorphic tag readable for TypeScript; runtime uses `as`.
  const Tag = as as 'div';
  return (
    <Tag
      ref={ref as Ref<HTMLDivElement>}
      className={cx('reveal', className)}
      style={delay ? { ...style, transitionDelay: `${delay}ms` } : style}
    >
      {children}
    </Tag>
  );
};

type SectionHeadingProps = {
  eyebrow: string;
  eyebrowEn?: string;
  title: ReactNode;
  lead?: ReactNode;
  align?: 'start' | 'center';
  id?: string;
};

export const SectionHeading = ({
  eyebrow,
  eyebrowEn,
  title,
  lead,
  align = 'start',
  id,
}: SectionHeadingProps) => (
  <Reveal className={cx('sec-head', align === 'center' && 'sec-head--center')}>
    <p className="eyebrow">
      <span className="eyebrow__dot" aria-hidden="true" />
      {eyebrow}
      {eyebrowEn ? (
        <span className="eyebrow__en" aria-hidden="true">
          {eyebrowEn}
        </span>
      ) : null}
    </p>
    <h2 className="sec-title" id={id}>
      {title}
    </h2>
    {lead ? <p className="sec-lead">{lead}</p> : null}
  </Reveal>
);
