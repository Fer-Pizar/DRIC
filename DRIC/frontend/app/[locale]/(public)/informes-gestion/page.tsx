import Header from "@/components/layout/Header";
import Footer from "@/components/layout/Footer";
import Card from "@mui/material/Card";
import Button from "@mui/material/Button";
import DownloadRoundedIcon from "@mui/icons-material/DownloadRounded";
import CalendarMonthRoundedIcon from "@mui/icons-material/CalendarMonthRounded";
import SearchRoundedIcon from "@mui/icons-material/SearchRounded";
import { reportDownloadHref } from "@/lib/reports/reportLinks";
import { getOptionalPageBySlug } from "@/lib/api/pages";
import type { CmsBlock, CmsPage } from "@/types/cms";

type Props = {
  params: Promise<{ locale: string }>;
};

const content = {
  es: {
    eyebrow: "Transparencia institucional",
    title: "Informes de Gestión",
    intro:
      "Consulta los informes institucionales de la Dirección de Relaciones Internacionales y Convenios, organizados por gestión para fortalecer la transparencia y el acceso público a la información.",
    archiveLabel: "Archivo DRIC",
    archiveDescription:
      "Una colección histórica de gestiones institucionales preparada para consulta pública y descarga documental.",
    exploreLabel: "Explorar documentos",
    archiveTitle: "Archivo de informes",
    searchPlaceholder: "Buscar informe...",
    coverEyebrow: "Dirección de",
    coverTitle: "Relaciones Internacionales y Convenios",
    yearLabel: "Gestión",
    downloadLabel: "Descargar PDF",
    reports: [
      { title: "Informe de Gestión 2023", date: "Oct 15, 2024", year: "2023" },
      { title: "Informe de Gestión 2022", date: "Nov 29, 2023", year: "2022" },
      { title: "Informe DRIC 2021", date: "Mar 3, 2022", year: "2021" },
      { title: "Informe DRIC 2020", date: "Dic 28, 2020", year: "2020" },
      { title: "Informe DRIC 2019", date: "Dic 27, 2019", year: "2019" },
      { title: "Informe DRIC 2018", date: "Dic 27, 2018", year: "2018" },
      { title: "Informe DRIC 2017", date: "Dic 29, 2017", year: "2017" },
    ],
  },
  en: {
    eyebrow: "Institutional transparency",
    title: "Management Reports",
    intro:
      "Review the institutional reports of the Directorate of International Relations and Agreements, organized by year to strengthen transparency and public access to information.",
    archiveLabel: "DRIC Archive",
    archiveDescription:
      "A historical collection of institutional terms prepared for public consultation and document downloads.",
    exploreLabel: "Explore documents",
    archiveTitle: "Reports archive",
    searchPlaceholder: "Search report...",
    coverEyebrow: "Directorate of",
    coverTitle: "International Relations and Agreements",
    yearLabel: "Year",
    downloadLabel: "Download PDF",
    reports: [
      { title: "Management Report 2023", date: "Oct 15, 2024", year: "2023" },
      { title: "Management Report 2022", date: "Nov 29, 2023", year: "2022" },
      { title: "DRIC Report 2021", date: "Mar 3, 2022", year: "2021" },
      { title: "DRIC Report 2020", date: "Dec 28, 2020", year: "2020" },
      { title: "DRIC Report 2019", date: "Dec 27, 2019", year: "2019" },
      { title: "DRIC Report 2018", date: "Dec 27, 2018", year: "2018" },
      { title: "DRIC Report 2017", date: "Dec 29, 2017", year: "2017" },
    ],
  },
};

export default async function InformesGestionPage({ params }: Props) {
  const { locale } = await params;
  const isEnglish = locale === "en";
  const language = isEnglish ? "en" : "es";
  const cmsPage = await getOptionalPageBySlug("informes-gestion", language);
  const t = cmsContent(cmsPage, language);
  const reports = cmsReports(cmsPage) ?? t.reports;
  const archiveRange = reportRange(reports);

  return (
    <main className="dric-theme-page dric-reports-page min-h-screen overflow-x-hidden bg-[#020617] text-white">
      <Header />

      <section className="dric-reports-hero relative isolate px-5 pb-20 pt-[122px] sm:pt-[136px] md:px-10 md:pt-[140px] lg:px-12">
        <div className="mx-auto grid max-w-7xl gap-12 lg:grid-cols-[minmax(0,1fr)_minmax(0,28rem)] lg:items-end">
          <div>
            <p
              className={`mb-5 inline-flex max-w-full rounded-full border border-white/15 bg-white/10 px-4 py-2 text-xs font-semibold uppercase text-white/80 backdrop-blur sm:px-5 ${
                isEnglish ? "tracking-[0.16em] sm:tracking-[0.28em]" : "tracking-[0.28em]"
              }`}
            >
              {t.eyebrow}
            </p>

            <h1
              className={`max-w-5xl break-words font-light uppercase ${
                isEnglish
                  ? "text-[2.4rem] leading-[1.04] tracking-[-0.025em] sm:text-5xl md:text-7xl md:leading-[0.9] md:tracking-[-0.07em] lg:text-8xl"
                  : "text-5xl leading-[0.9] tracking-[-0.07em] md:text-7xl lg:text-8xl"
              }`}
            >
              {t.title}
            </h1>

            <p
              className={`w-full hyphens-none text-justify text-white/70 [text-align-last:left] ${
                isEnglish
                  ? "mt-6 text-sm leading-7 sm:text-base md:mt-8 md:text-lg md:leading-8"
                  : "mt-8 text-base leading-8 md:text-lg"
              }`}
            >
              {t.intro}
            </p>
          </div>

          <div className="dric-reports-summary w-full rounded-3xl border border-white/10 bg-white/10 p-5 backdrop-blur-xl sm:p-7 md:ml-auto md:max-w-md md:rounded-[2rem]">
            <p
              className={`text-sm font-bold uppercase text-white/55 ${
                isEnglish ? "tracking-[0.16em] sm:tracking-[0.24em]" : "tracking-[0.24em]"
              }`}
            >
              {t.archiveLabel}
            </p>

            <p
              className={`mt-5 font-light ${
                isEnglish
                  ? "text-[2.65rem] leading-none tracking-[-0.035em] sm:text-5xl sm:tracking-[-0.06em]"
                  : "text-5xl tracking-[-0.06em]"
              }`}
            >
              {archiveRange}
            </p>

            <p className="mt-4 text-sm leading-7 text-white/65">
              {t.archiveDescription}
            </p>
          </div>
        </div>
      </section>

      <section className="dric-reports-section relative isolate overflow-hidden px-5 pb-10 pt-20 text-white md:px-10 lg:px-12">
        <div className="mx-auto max-w-7xl">
          <div className="mb-12 grid gap-6 lg:grid-cols-[1fr_0.8fr] lg:items-end">
            <div>
              <p className="text-sm font-bold uppercase tracking-[0.25em] text-[#E30613]">
                {t.exploreLabel}
              </p>

              <h2 className="mt-4 text-4xl font-semibold tracking-[-0.04em] md:text-5xl">
                {t.archiveTitle}
              </h2>
            </div>

            <label className="dric-reports-search flex items-center rounded-full border border-white/10 bg-white/[0.06] px-5 py-4 shadow-2xl shadow-black/20 backdrop-blur-xl">
              <SearchRoundedIcon sx={{ mr: 1.5, color: "#003770", fontSize: 30 }} />
              <input
                type="search"
                placeholder={t.searchPlaceholder}
                className="dric-reports-search-input w-full bg-transparent text-base text-white outline-none placeholder:text-white/42"
              />
            </label>
          </div>

          <div className="grid gap-7 sm:grid-cols-2 xl:grid-cols-3">
            {reports.map((report) => (
              <Card
                className="dric-reports-card dric-reports-book-card"
                key={report.year}
                sx={{
                  borderRadius: "26px",
                  overflow: "hidden",
                  background: "transparent",
                  border: "0",
                  boxShadow: "none",
                  color: "white",
                }}
              >
                <div className="dric-reports-book-shell">
                  <div className="dric-reports-book-cover relative min-h-[285px] overflow-hidden p-7 text-white">
                    <div className="dric-reports-book-spine">
                      <span>{report.year}</span>
                    </div>
                    <div className="dric-reports-book-edge" />

                    <div className="relative z-10 ml-12 flex min-h-[230px] flex-col">
                      <p className="text-xs font-bold uppercase tracking-[0.24em] text-white/68">
                        {t.coverEyebrow}
                      </p>

                      <h3 className="mt-4 max-w-xs text-2xl font-black leading-tight tracking-[-0.04em]">
                        {t.coverTitle}
                      </h3>

                      <div className="mt-auto">
                        <p className="dric-reports-book-year">{report.year}</p>
                        <div className="mt-4 h-px w-20 bg-white/45" />
                        <p className="mt-4 text-xs font-bold uppercase tracking-[0.22em] text-white/62">
                          {report.title}
                        </p>
                      </div>
                    </div>
                  </div>

                  <div className="dric-reports-card-body p-7">
                    <p className="text-sm font-bold uppercase tracking-[0.22em] text-[#67e8f9]">
                      {t.yearLabel} {report.year}
                    </p>

                    <h3 className="mt-3 text-2xl font-bold tracking-[-0.04em] text-white">
                      {report.title}
                    </h3>

                    <div className="mt-5 flex items-center gap-2 text-sm font-semibold text-white/58">
                      <CalendarMonthRoundedIcon sx={{ fontSize: 19, color: "#E30613" }} />
                      {report.date}
                    </div>

                      <Button
                        component="a"
                        href={report.downloadUrl}
                        target={report.downloadUrl ? "_blank" : undefined}
                        rel={report.downloadUrl ? "noopener noreferrer" : undefined}
                        disabled={!report.downloadUrl}
                        className="dric-reports-download-button"
                        variant="contained"
                        endIcon={<DownloadRoundedIcon />}
                        sx={{
                          mt: 3.5,
                          borderRadius: "999px",
                          px: 3,
                          py: 1.1,
                          background: "linear-gradient(135deg,#0f766e,#003770)",
                          textTransform: "none",
                          fontWeight: 800,
                          boxShadow: "0 14px 34px rgba(14,116,144,0.22)",
                        }}
                      >
                        {t.downloadLabel}
                      </Button>
                  </div>
                </div>
              </Card>
            ))}
          </div>
        </div>
      </section>

      <Footer />
    </main>
  );
}

type ReportItem = {
  title: string;
  date: string;
  year: string;
  downloadUrl?: string;
};

function cmsContent(page: CmsPage | null, locale: "es" | "en") {
  const fallback = content[locale];
  const hero = page?.sections.find((section) => section.section_key === "reports.hero");
  const archive = page?.sections.find((section) => section.section_key === "reports.archive");
  const settings = archive?.settings ?? {};

  return {
    eyebrow: hero?.subtitle || fallback.eyebrow,
    title: page?.title || hero?.title || fallback.title,
    intro: hero?.summary || page?.summary || fallback.intro,
    archiveLabel: settingString(settings, `archive_label_${locale}`) || fallback.archiveLabel,
    archiveDescription: hero?.body || fallback.archiveDescription,
    exploreLabel: archive?.subtitle || fallback.exploreLabel,
    archiveTitle: archive?.title || fallback.archiveTitle,
    searchPlaceholder: fallback.searchPlaceholder,
    coverEyebrow: settingString(settings, `cover_eyebrow_${locale}`) || fallback.coverEyebrow,
    coverTitle: settingString(settings, `cover_title_${locale}`) || fallback.coverTitle,
    yearLabel: settingString(settings, `year_label_${locale}`) || fallback.yearLabel,
    downloadLabel: settingString(settings, `download_label_${locale}`) || fallback.downloadLabel,
    reports: fallback.reports.map((report) => ({ ...report, downloadUrl: reportDownloadHref(report.year) })),
  };
}

function cmsReports(page: CmsPage | null): ReportItem[] | null {
  const blocks = page?.sections
    .find((section) => section.section_key === "reports.archive")
    ?.blocks
    .filter((block) => block.type === "management_report");

  if (!blocks?.length) {
    return null;
  }

  const reports = blocks
    .map(reportFromBlock)
    .filter((report): report is ReportItem => Boolean(report))
    .sort((a, b) => Number(b.year) - Number(a.year));

  return reports.length ? reports : null;
}

function reportFromBlock(block: CmsBlock): ReportItem | null {
  const year = dataString(block, "year");

  if (!block.title || !year) {
    return null;
  }

  return {
    title: block.title,
    date: block.cta_label || "",
    year,
    downloadUrl: reportDownloadHref(year, dataString(block, "download_url")),
  };
}

function reportRange(reports: ReportItem[]): string {
  const years = reports
    .map((report) => Number(report.year))
    .filter((year) => Number.isFinite(year));

  if (!years.length) {
    return "2017—2023";
  }

  return `${Math.min(...years)}—${Math.max(...years)}`;
}

function settingString(settings: Record<string, unknown>, key: string): string | null {
  const value = settings[key];

  return typeof value === "string" && value.trim() ? value : null;
}

function dataString(block: CmsBlock, key: string): string | null {
  const value = block.data?.[key];

  return typeof value === "string" && value.trim() ? value : null;
}
