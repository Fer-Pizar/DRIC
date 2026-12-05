import { publicAssetHref } from "@/lib/api/assets";

const reportDownloadUrls: Record<string, string> = {
  "2023": "https://dric.umss.edu.bo/wp-content/uploads/2025/03/Reporte-DRIC-2023-revision-final_compressed.pdf",
  "2022": "https://dric.umss.edu.bo/wp-content/uploads/2023/11/Reporte-DRIC_-2022-edicion-final-comprimido.pdf",
  "2021": "https://dric.umss.edu.bo/wp-content/uploads/2022/03/DRIC-INFORME-2021_.pdf",
  "2020": "https://dric.umss.edu.bo/wp-content/uploads/2021/12/dric2020_compressed-1.pdf",
  "2019": "https://dric.umss.edu.bo/wp-content/uploads/2021/12/dric2019_compressed.pdf",
  "2018": "https://dric.umss.edu.bo/wp-content/uploads/2021/12/dric2018_compressed.pdf",
  "2017": "https://dric.umss.edu.bo/wp-content/uploads/2021/12/dric2017_compressed.pdf",
};

export function reportDownloadHref(year: string, url?: string | null): string | undefined {
  const customUrl = url?.trim();

  if (customUrl && customUrl !== "#") {
    return publicAssetHref(customUrl);
  }

  return reportDownloadUrls[year.trim()];
}
