import About from './components/About';
import Contact from './components/Contact';
import ContactOrb from './components/ContactOrb';
import Footer from './components/Footer';
import Header from './components/Header';
import Hero from './components/Hero';
import Industries from './components/Industries';
import Portfolio from './components/Portfolio';
import Services from './components/Services';
import Timeline from './components/Timeline';
import Tools from './components/Tools';
import VideoShowcase from './components/VideoShowcase';
import { nav } from './data/content';
import { useActiveSection } from './lib/hooks';

const SECTION_IDS = nav.map((item) => item.id);

export default function App() {
  const activeSection = useActiveSection(SECTION_IDS);

  return (
    <>
      <a className="skip-link" href="#work">
        رفتن به نمونه‌کارها
      </a>

      <Header active={activeSection} />

      <main>
        <Hero />
        <About />
        <Services />
        <Portfolio />
        <Timeline />
        <Tools />
        <Industries />
        <VideoShowcase />
        <Contact />
      </main>

      <Footer />
      <ContactOrb />
    </>
  );
}
