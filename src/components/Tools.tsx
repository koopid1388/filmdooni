import { tools } from '../data/content';
import { cx } from '../lib/utils';
import { Reveal, SectionHeading } from './Reveal';

export default function Tools() {
  return (
    <section className="section tools" id="tools">
      <div className="shell tools__grid">
        <div className="tools__copy">
          <SectionHeading
            eyebrow="ابزارها"
            eyebrowEn="TOOLS"
            title="ابزارهای طراحی من"
            lead="دو ابزاری که کارهای این گالری با آن‌ها ساخته شده‌اند."
          />
        </div>

        <div className="tools__cards">
          {tools.map((tool, index) => (
            <Reveal
              as="article"
              className={cx('tool', `tool--${tool.tone}`)}
              delay={index * 100}
              key={tool.name}
            >
              <span className="tool__mark" aria-hidden="true">
                {tool.mark}
              </span>
              <div className="tool__meta">
                <h3>{tool.nameFa}</h3>
                <p className="tool__name">{tool.name}</p>
                <p className="tool__text">{tool.text}</p>
              </div>
            </Reveal>
          ))}
        </div>
      </div>
    </section>
  );
}
