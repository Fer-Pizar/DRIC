"use client";

import Link from "next/link";
import Image from "next/image";
import { usePathname } from "next/navigation";
import { ArrowLeft, Home } from "lucide-react";
import styles from "./PublicNotFound.module.css";

export default function PublicNotFound() {
  const pathname = usePathname();
  const isEnglish = pathname?.startsWith("/en") ?? false;
  const homeHref = isEnglish ? "/en/inicio" : "/es/inicio";
  const copy = isEnglish
    ? {
        imageAlt: "DRIC robot with low battery",
        title: "Oops, that page was not found.",
        description:
          "The address may be incomplete, the link may have changed, or the page may no longer be available. You can return to the homepage and continue browsing the DRIC website.",
        back: "Go back",
        home: "Go to homepage",
        site: "University website",
      }
    : {
        imageAlt: "Robotcito DRIC sin batería",
        title: "Oops, no se encontró esa página.",
        description:
          "La dirección puede estar incompleta, el enlace pudo cambiar o la página ya no está disponible. Puedes volver al inicio y continuar navegando por el sitio DRIC.",
        back: "Volver atrás",
        home: "Ir al inicio",
        site: "Sitio institucional",
      };

  return (
    <main className={styles.page} lang={isEnglish ? "en" : "es"}>
      <section className={styles.card} aria-labelledby="public-error-title">
        <div className={styles.visual}>
          <div className={styles.brand}>
            <Image className={styles.logo} src="/images/brand/DRIC_logo.png" alt="DRIC" width={58} height={58} unoptimized />
            <div>
              <strong>DRIC · UMSS</strong>
              <span>{copy.site}</span>
            </div>
          </div>
          <div className={styles.illustration}>
            <Image
              className={styles.robot}
              src="/images/errors/robotcito-dric.png"
              alt={copy.imageAlt}
              width={340}
              height={360}
              unoptimized
            />
          </div>
        </div>

        <div className={styles.content}>
          <span className={styles.status}>404</span>
          <h1 id="public-error-title" className={styles.title}>
            {copy.title}
          </h1>

          <p className={styles.message}>
            {copy.description}
          </p>

          <div className={styles.actions}>
            <button
              type="button"
              onClick={() => history.back()}
              className={styles.button}
            >
              <ArrowLeft aria-hidden="true" size={18} strokeWidth={1.7} />
              {copy.back}
            </button>

            <Link
              href={homeHref}
              className={`${styles.button} ${styles.primary}`}
            >
              <Home aria-hidden="true" size={18} strokeWidth={1.7} />
              {copy.home}
            </Link>
          </div>
        </div>
      </section>
    </main>
  );
}
