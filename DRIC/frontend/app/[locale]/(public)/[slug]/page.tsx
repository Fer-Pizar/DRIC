import Image from "next/image";
import Link from "next/link";
import { cache } from "react";
import type { Metadata } from "next";
import { notFound } from "next/navigation";
import { ArrowUpRight } from "lucide-react";
import Header from "@/components/layout/Header";
import Footer from "@/components/layout/Footer";
import { publicAssetHref } from "@/lib/api/assets";
import type { CmsPage } from "@/types/cms";
import styles from "./page.module.css";

export const dynamic = "force-dynamic";

type Copy = {
  title: string;
  description: string;
  body?: string;
  hero_alt?: string;
  cta_label?: string;
  cards_title?: string;
  gallery_title?: string;
};
type ItemCopy = { title?: string; description?: string; label?: string; alt?: string; caption?: string };
type Item = { id: string; image?: string | null; url?: string | null; es: ItemCopy; en: ItemCopy };
type Content = {
  template: "institutional" | "editorial" | "cards";
  copy: { es: Copy; en: Copy };
  hero_image?: string | null;
  cta_url?: string | null;
  cards: Item[];
  gallery: Item[];
};
type Props = { params: Promise<{ locale: string; slug: string }> };

const loadPage = cache(async (slug: string, locale: string): Promise<CmsPage> => {
  const base = process.env.NEXT_PUBLIC_API_BASE_URL ?? "http://127.0.0.1:8000/api";
  const response = await fetch(`${base}/pages/${encodeURIComponent(slug)}?locale=${encodeURIComponent(locale)}`, { cache: "no-store", headers: { Accept: "application/json" } });
  if (response.status === 404) notFound();
  if (!response.ok) throw new Error("Unable to load this page. Please try again.");
  const json = await response.json();
  const page: CmsPage = json.data ?? json;
  if (page.page_type !== "guided") notFound();
  return page;
});

function destination(url: string | null | undefined, locale: string): string | null {
  if (!url) return null;
  if (/^https?:\/\//i.test(url)) return url;
  if (!url.startsWith("/") || url.startsWith("//")) return null;
  return `/${locale}${url.replace(/^\/(es|en)(?=\/|$)/, "")}`;
}

export async function generateMetadata({ params }: Props): Promise<Metadata> {
  const { locale, slug } = await params;
  if (!["es", "en"].includes(locale)) notFound();
  const page = await loadPage(slug, locale);
  return { title: `${page.title ?? "DRIC"} · DRIC UMSS`, description: page.summary ?? undefined, alternates: { languages: { es: `/es/${slug}`, en: `/en/${slug}` } } };
}

export default async function GuidedPage({ params }: Props) {
  const { locale, slug } = await params;
  if (locale !== "es" && locale !== "en") notFound();
  const page = await loadPage(slug, locale);
  const content = page.sections.find((section) => section.section_key === "guided.content")?.settings as Content | undefined;
  const copy = content?.copy[locale];
  if (!content || !copy) notFound();
  const cta = destination(content.cta_url, locale);
  const paragraphs = (copy.body ?? "").split(/\n\s*\n/).filter((text) => text.trim());
  const cardsTitle = copy.cards_title || (locale === "es" ? "Información y recursos" : "Information and resources");
  const galleryTitle = copy.gallery_title || (locale === "es" ? "En imágenes" : "In pictures");

  return (
    <main className={`dric-theme-page ${styles.page}`}>
      <Header />
      <div className={styles.container}>
        <header className={`${styles.hero} ${content.template === "editorial" ? styles.editorial : ""} ${content.template === "cards" ? styles.directory : ""}`}>
          <div className={styles.heroCopy}>
            <p className={styles.kicker}>DRIC · Universidad Mayor de San Simón</p>
            <h1>{copy.title}</h1>
            <p className={styles.description}>{copy.description}</p>
            {cta && copy.cta_label && <Link href={cta} className={styles.button}>{copy.cta_label}<ArrowUpRight size={19} aria-hidden="true" /></Link>}
          </div>
          {content.hero_image && <div className={styles.heroImage}><Image src={publicAssetHref(content.hero_image)} alt={copy.hero_alt || copy.title} width={1440} height={900} unoptimized priority /></div>}
        </header>
        {paragraphs.length > 0 && <section className={styles.prose} aria-label={locale === "es" ? "Contenido" : "Content"}>{paragraphs.map((paragraph, index) => <p key={index}>{paragraph}</p>)}</section>}
        {content.cards.length > 0 && <section className={styles.section} aria-labelledby="guided-cards-title">
          <div className={styles.sectionHeading}><span className={styles.kicker}>{locale === "es" ? "Explora" : "Explore"}</span><h2 id="guided-cards-title">{cardsTitle}</h2></div>
          <div className={`${styles.cards} ${content.template === "editorial" ? styles.wideCards : ""}`}>
            {content.cards.map((card) => {
              const text = card[locale];
              const href = destination(card.url, locale);
              return <article key={card.id} className={styles.card}>
                {card.image && <div className={styles.cardImage}><Image src={publicAssetHref(card.image)} alt={text.alt || text.title || ""} width={800} height={500} unoptimized /></div>}
                <div className={styles.cardBody}><h3>{text.title}</h3><p>{text.description}</p>{href && <Link href={href} className={styles.cardLink}>{text.label || (locale === "es" ? "Más información" : "Learn more")}<ArrowUpRight size={18} aria-hidden="true" /></Link>}</div>
              </article>;
            })}
          </div>
        </section>}
        {content.gallery.length > 0 && <section className={styles.section} aria-labelledby="guided-gallery-title">
          <div className={styles.sectionHeading}><span className={styles.kicker}>{locale === "es" ? "Galería" : "Gallery"}</span><h2 id="guided-gallery-title">{galleryTitle}</h2></div>
          <div className={styles.gallery}>{content.gallery.map((image) => <figure key={image.id}>{image.image && <Image src={publicAssetHref(image.image)} alt={image[locale].alt || ""} width={1000} height={750} unoptimized />}{image[locale].caption && <figcaption>{image[locale].caption}</figcaption>}</figure>)}</div>
        </section>}
      </div>
      <Footer />
    </main>
  );
}
