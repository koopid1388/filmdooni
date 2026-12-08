import { useMemo, useState } from 'react';
import { featuredIds } from '../data/content';
import { categories, projects, type Project, type ProjectCategory } from '../data/projects';
import { cx, faNum } from '../lib/utils';
import { ArrowLeft } from './Icons';
import ProjectModal from './ProjectModal';
import { Reveal, SectionHeading } from './Reveal';

const countFor = (key: ProjectCategory | 'all') =>
  key === 'all' ? projects.length : projects.filter((project) => project.category === key).length;

const featured = featuredIds
  .map((id) => projects.find((project) => project.id === id))
  .filter((project): project is Project => Boolean(project));

type Viewer = { items: Project[]; index: number };

export default function Portfolio() {
  const [filter, setFilter] = useState<ProjectCategory | 'all'>('all');
  const [viewer, setViewer] = useState<Viewer | null>(null);

  const list = useMemo(
    () => (filter === 'all' ? projects : projects.filter((project) => project.category === filter)),
    [filter],
  );

  const openFeatured = (project: Project) =>
    setViewer({ items: projects, index: projects.findIndex((item) => item.id === project.id) });

  return (
    <>
      <section className="section work" id="work">
        <div className="shell">
          <SectionHeading
            eyebrow="نمونه‌کارها"
            eyebrowEn="SELECTED WORK"
            title="نمونه‌کارها؛ کار واقعی، برای برندهای واقعی"
            lead="هر پروژه با نیاز و هویت همان برند طراحی شده است. دسته را انتخاب کنید و روی هر کار بزنید تا جزئیات، ابعاد و همه‌ی اسلایدها را ببینید."
            align="center"
          />

          <div className="featured">
            {featured.map((project, position) => (
              <Reveal
                as="article"
                className={cx('fcard', `fcard--${position + 1}`)}
                delay={position * 90}
                key={project.id}
              >
                <button
                  type="button"
                  className="fcard__btn"
                  onClick={() => openFeatured(project)}
                  aria-label={`مشاهده‌ی ${project.title} — ${project.categoryLabel}`}
                >
                  <span className="fcard__media">
                    <img
                      src={project.slides[0].src}
                      alt={`${project.title} — ${project.categoryLabel}`}
                      width={project.slides[0].w}
                      height={project.slides[0].h}
                      loading="lazy"
                      decoding="async"
                    />
                  </span>
                  <span className="fcard__body">
                    <span className="fcard__cat">{project.categoryLabel}</span>
                    <span className="fcard__title">{project.title}</span>
                    <span className="fcard__caption">{project.caption}</span>
                    <span className="fcard__more">
                      مشاهده‌ی پروژه
                      <ArrowLeft className="fcard__arrow" />
                    </span>
                  </span>
                </button>
              </Reveal>
            ))}
          </div>

          <Reveal className="work__toolbar">
            <div className="filters" role="group" aria-label="فیلتر نمونه‌کارها بر اساس دسته">
              {categories.map((category) => (
                <button
                  key={category.key}
                  type="button"
                  className={cx('filter', filter === category.key && 'is-active')}
                  aria-pressed={filter === category.key}
                  onClick={() => setFilter(category.key)}
                >
                  {category.label}
                  <span className="filter__count">{faNum(countFor(category.key))}</span>
                </button>
              ))}
            </div>
            <p className="work__count" aria-live="polite">
              {faNum(list.length)} پروژه
            </p>
          </Reveal>

          <div className="gallery" key={filter}>
            {list.map((project, position) => (
              <Reveal
                as="article"
                className="gcard"
                key={project.id}
                delay={Math.min(position, 5) * 45}
              >
                <button
                  type="button"
                  className="gcard__btn"
                  onClick={() => setViewer({ items: list, index: position })}
                  aria-label={`مشاهده‌ی ${project.title} — ${project.categoryLabel}`}
                >
                  <span
                    className="gcard__media"
                    style={{ aspectRatio: `${project.slides[0].w} / ${project.slides[0].h}` }}
                  >
                    <img
                      src={project.slides[0].src}
                      alt={`${project.title} — ${project.categoryLabel}`}
                      width={project.slides[0].w}
                      height={project.slides[0].h}
                      loading="lazy"
                      decoding="async"
                    />
                    {project.slides.length > 1 ? (
                      <span className="gcard__badge">{faNum(project.slides.length)} اسلاید</span>
                    ) : null}
                  </span>
                  <span className="gcard__body">
                    <span className="gcard__top">
                      <span className="gcard__cat">{project.categoryLabel}</span>
                      <span className="gcard__open" aria-hidden="true">
                        <ArrowLeft />
                      </span>
                    </span>
                    <span className="gcard__title">{project.title}</span>
                    <span className="gcard__caption">{project.caption}</span>
                  </span>
                </button>
              </Reveal>
            ))}
          </div>
        </div>
      </section>

      {viewer ? (
        <ProjectModal
          items={viewer.items}
          index={viewer.index}
          onIndexChange={(nextIndex) => setViewer((current) => (current ? { ...current, index: nextIndex } : current))}
          onClose={() => setViewer(null)}
        />
      ) : null}
    </>
  );
}
