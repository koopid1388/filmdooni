import { timeline } from '../data/content';
import { cx } from '../lib/utils';
import { Reveal, SectionHeading } from './Reveal';

export default function Timeline() {
  return (
    <section className="section journey" id="timeline">
      <div className="shell">
        <SectionHeading
          eyebrow="مسیر کاری"
          eyebrowEn="JOURNEY"
          title="چهار سال رشد؛ از تدوین تا طراحی برند"
          lead="مسیری که از تدوین ویدیو شروع شد و به طراحی پروژه‌های شرکتی رسید."
          align="center"
        />

        <ol className="timeline">
          {timeline.map((item, index) => (
            <Reveal
              as="li"
              className={cx('titem', `titem--${item.tint}`)}
              delay={index * 80}
              key={item.year}
            >
              <span className="titem__year">{item.year}</span>
              <div className="titem__card">
                <h3>{item.title}</h3>
                <p>{item.text}</p>
              </div>
            </Reveal>
          ))}
        </ol>
      </div>
    </section>
  );
}
