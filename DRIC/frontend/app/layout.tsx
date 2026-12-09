import type { Metadata } from "next";
import { Comfortaa, Poiret_One } from "next/font/google";
import favicon from "./favicon.png";
import "./globals.css";

const comfortaa = Comfortaa({
  variable: "--font-comfortaa",
  subsets: ["latin"],
});

const poiretOne = Poiret_One({
  variable: "--font-poiret-one",
  subsets: ["latin"],
  weight: "400",
});

export const metadata: Metadata = {
  title: "DRIC",
  description: "Dirección de Relaciones Internacionales y Convenios",
  icons: {
    icon: { url: favicon.src, type: "image/png" },
    apple: { url: favicon.src, type: "image/png" },
  },
};

export default function RootLayout({
  children,
}: Readonly<{
  children: React.ReactNode;
}>) {
  return (
    <html lang="es" suppressHydrationWarning>
      <body className={`${comfortaa.variable} ${poiretOne.variable} antialiased`}>
        {children}
      </body>
    </html>
  );
}
