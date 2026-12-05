"use client";

import { useId, useState, type ReactNode } from "react";
import { ChevronDown } from "lucide-react";

type Props = {
  title: string;
  description: string;
  isEnglish: boolean;
  children: ReactNode;
};

export default function MobileCallCard({ title, description, isEnglish, children }: Props) {
  const [expanded, setExpanded] = useState(false);
  const contentId = useId();
  const label = isEnglish
    ? expanded ? "Show less" : "View full call"
    : expanded ? "Ver menos" : "Ver convocatoria completa";

  return (
    <article
      data-expanded={expanded}
      className="dric-mobility-call-card dric-mobile-call-card group relative overflow-hidden rounded-[2rem] border border-white/10 bg-white/[0.055] p-6 shadow-2xl shadow-black/20 backdrop-blur-xl transition duration-300 hover:-translate-y-1 hover:border-cyan-200/45 hover:bg-white/[0.075] md:p-7"
    >
      <span className="absolute inset-x-7 top-0 h-1 rounded-b-full bg-gradient-to-r from-[#b1040f] via-cyan-200 to-transparent opacity-90" />
      <div className="relative">
        <h3 className="pt-4 text-2xl font-semibold leading-tight tracking-[-0.04em] text-white">
          {title}
        </h3>
        <p className="dric-mobile-call-description mt-4 whitespace-pre-line text-sm leading-7 text-white/66">
          {description}
        </p>
        <span className="mt-4 flex items-center justify-center gap-2 text-xs font-semibold text-cyan-200 sm:hidden" aria-hidden="true">
          {label}
          <ChevronDown className={`h-4 w-4 transition-transform ${expanded ? "rotate-180" : ""}`} />
        </span>
        <button
          type="button"
          className="absolute inset-0 cursor-pointer rounded-xl focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-cyan-300 sm:hidden"
          aria-expanded={expanded}
          aria-controls={contentId}
          aria-label={`${label}: ${title}`}
          onClick={() => setExpanded((value) => !value)}
        />
      </div>
      <div id={contentId} className="dric-mobile-call-content">
        {children}
      </div>
    </article>
  );
}
