"use client";

import { useEffect, useRef, useState } from "react";
import CheckRoundedIcon from "@mui/icons-material/CheckRounded";
import KeyboardArrowDownRoundedIcon from "@mui/icons-material/KeyboardArrowDownRounded";
import MenuItem from "@mui/material/MenuItem";
import Select from "@mui/material/Select";
import Header from "@/components/layout/Header";
import Footer from "@/components/layout/Footer";
import { appointmentLocalDate, validateAppointment } from "@/lib/appointments/validation";

type Props = {
  params: Promise<{ locale: string }>;
};

const content = {
  es: {
    eyebrow: "Atención DRIC",
    title: "Consulta o agenda una cita con la DRIC",
    intro:
      "Cuéntanos brevemente el motivo de tu consulta para orientar mejor tu atención. El mensaje será preparado para enviarse al correo institucional de la DRIC.",
    name: "Nombre completo",
    nameRequired: "Escribe tu nombre completo.",
    nameLength: "El nombre debe tener entre 3 y 50 caracteres.",
    nameInvalid: "Ingresa un nombre válido.",
    phoneInvalid: "Ingresa un teléfono válido.",
    dateInvalid: "Ingresa una fecha válida.",
    datePast: "Selecciona la fecha de hoy o una posterior, según tu hora local.",
    messageLength: "La consulta no debe superar los 3000 caracteres.",
    messageInvalid: "Revisa el texto de tu consulta.",
    emailRequired: "Ingresa un correo válido.",
    emailInvalid: "Ingresa un correo válido.",
    topicRequired: "Selecciona el motivo de la cita.",
    messageRequired: "Describe tu consulta.",
    consentRequired: "Acepta el uso de tus datos para gestionar la solicitud.",
    email: "Correo electrónico",
    phone: "Teléfono o WhatsApp",
    topic: "Motivo de la cita",
    date: "Fecha sugerida",
    message: "Describe tu consulta",
    consent:
      "Acepto que mis datos sean usados únicamente para gestionar esta solicitud de cita.",
    button: "Enviar solicitud",
    sending: "Enviando solicitud...",
    success: "Tu solicitud fue enviada exitosamente. La DRIC recibirá el mensaje por correo electrónico.",
    error: "No se pudo enviar la solicitud. Inténtalo nuevamente en unos minutos.",
    topics: [
      "Convenios",
      "Becas y movilidad",
      "Certificados",
      "Cooperación internacional",
      "Otro",
    ],
  },
  en: {
    eyebrow: "DRIC Assistance",
    title: "Ask or schedule an appointment with DRIC",
    intro:
      "Tell us briefly the reason for your request so we can guide your appointment properly. The message will be prepared to be sent to DRIC’s institutional email.",
    name: "Full name",
    nameRequired: "Enter your full name.",
    nameLength: "Your name must contain between 3 and 50 characters.",
    nameInvalid: "Enter a valid name.",
    phoneInvalid: "Enter a valid phone number.",
    dateInvalid: "Enter a valid date.",
    datePast: "Select today or a later date, based on your local time.",
    messageLength: "Your request must not exceed 3000 characters.",
    messageInvalid: "Review the text of your request.",
    emailRequired: "Enter a valid email address.",
    emailInvalid: "Enter a valid email address.",
    topicRequired: "Select an appointment topic.",
    messageRequired: "Describe your request.",
    consentRequired: "Agree to the use of your data to handle this request.",
    email: "Email address",
    phone: "Phone or WhatsApp",
    topic: "Appointment topic",
    date: "Suggested date",
    message: "Describe your request",
    consent:
      "I agree that my data will be used only to manage this appointment request.",
    button: "Send request",
    sending: "Sending request...",
    success: "Your request was sent successfully. DRIC will receive the message by email.",
    error: "The request could not be sent. Please try again in a few minutes.",
    topics: [
      "Agreements",
      "Scholarships and mobility",
      "Certificates",
      "International cooperation",
      "Other",
    ],
  },
};

const API_BASE_URL = process.env.NEXT_PUBLIC_API_BASE_URL ?? "http://127.0.0.1:8000/api";

export default function AgendarCitaPage({ params }: Props) {
  const [locale, setLocale] = useState<"es" | "en">("es");
  const t = content[locale];
  const topicRef = useRef<HTMLDivElement>(null);
  const [topicWidth, setTopicWidth] = useState<number>();
  const [today, setToday] = useState("");

  useEffect(() => {
    const refreshToday = () => setToday(appointmentLocalDate());
    refreshToday();
    const timer = window.setInterval(refreshToday, 60000);
    window.addEventListener("focus", refreshToday);
    return () => {
      window.clearInterval(timer);
      window.removeEventListener("focus", refreshToday);
    };
  }, []);

  useEffect(() => {
    const element = topicRef.current;
    if (!element) return;
    const observer = new ResizeObserver(() => setTopicWidth(element.getBoundingClientRect().width));
    observer.observe(element);
    return () => observer.disconnect();
  }, []);

  useEffect(() => {
    params.then(({ locale }) => {
      setLocale(locale === "en" ? "en" : "es");
    });
  }, [params]);

  const [form, setForm] = useState({
    name: "",
    email: "",
    phone: "",
    topic: "",
    date: "",
    message: "",
    consent: false,
  });
  const [errors, setErrors] = useState<Record<string, string>>({});
  const [status, setStatus] = useState<"idle" | "sending" | "success" | "error">("idle");

  const updateField = (field: string, value: string) => {
    setForm((prev) => ({ ...prev, [field]: value }));
    const emailError = field === "email" ? validateAppointment({ ...form, email: value }, t.topics).email : undefined;
    setErrors((prev) => ({ ...prev, [field]: emailError ? t[emailError] : "" }));
  };

  const handleSubmit = async (event: React.FormEvent<HTMLFormElement>) => {
    event.preventDefault();

    const validationErrors = validateAppointment(form, t.topics);
    const nextErrors = Object.fromEntries(Object.entries(validationErrors).map(([field, key]) => [field, t[key]]));
    setErrors(nextErrors);
    if (Object.keys(nextErrors).length) {
      const field = event.currentTarget.querySelector<HTMLElement>('[name="' + Object.keys(nextErrors)[0] + '"]');
      const focusTarget = field?.closest(".MuiInputBase-root")?.querySelector<HTMLElement>('[role="combobox"]') ?? field;
      focusTarget?.focus();
      return;
    }

    setStatus("sending");

    try {
      const response = await fetch(`${API_BASE_URL}/appointments`, {
        method: "POST",
        headers: {
          Accept: "application/json",
          "Content-Type": "application/json",
        },
        body: JSON.stringify({
          ...form,
          name: form.name.trim().normalize("NFC"),
          email: form.email.trim(),
          phone: form.phone.trim(),
          message: form.message.trim(),
          timezone: Intl.DateTimeFormat().resolvedOptions().timeZone,
          locale,
        }),
      });

      if (response.status === 422) {
        const result = await response.json();
        const fieldErrors: Record<string, string> = {};
        for (const [field, messages] of Object.entries(result.errors ?? {})) {
          if (Array.isArray(messages)) fieldErrors[field] = String(messages[0]);
        }
        setErrors(fieldErrors);
        setStatus("idle");
        return;
      }

      if (!response.ok) {
        throw new Error("Appointment request failed");
      }

      setForm({
        name: "",
        email: "",
        phone: "",
        topic: "",
        date: "",
        message: "",
        consent: false,
      });
      setStatus("success");
    } catch {
      setStatus("error");
    }
  };

  return (
    <main className="dric-theme-page dric-appointment-page min-h-screen overflow-x-hidden bg-[#020617] text-white">
      <Header />

      <section className="dric-appointment-section relative isolate px-4 pb-20 pt-36 sm:px-6 sm:pb-24 sm:pt-40 md:pb-28 md:pt-44">
        <div className="dric-appointment-glow absolute inset-0 -z-10 bg-[radial-gradient(circle_at_top_left,rgba(0,55,112,0.18),transparent_34%),radial-gradient(circle_at_bottom_right,rgba(227,6,19,0.14),transparent_36%)]" />

        <div className="mx-auto grid max-w-7xl items-start gap-8 sm:gap-10 lg:grid-cols-[0.9fr_1.1fr] lg:gap-12">
          <div className="min-w-0 lg:pt-8">
            <p className="text-xs uppercase tracking-[0.22em] text-[#E30613] sm:text-sm sm:tracking-[0.35em]">
              {t.eyebrow}
            </p>

            <h1 className="mt-5 max-w-full break-words text-[2.7rem] font-light leading-[1.08] tracking-[-0.025em] sm:mt-6 sm:text-5xl sm:leading-tight sm:tracking-wide md:text-6xl lg:text-7xl">
              {t.title}
            </h1>

            <p className="dric-appointment-muted mt-6 max-w-2xl text-base leading-8 text-white/60 sm:mt-8 sm:text-lg sm:leading-relaxed">
              {t.intro}
            </p>

          </div>

          <form
            noValidate
            onBlur={(event) => {
              const field = event.target.getAttribute("name");
              if (!field) return;
              const key = validateAppointment(form, t.topics)[field];
              setErrors((prev) => ({ ...prev, [field]: key ? t[key] : "" }));
            }}
            onSubmit={handleSubmit}
            className="dric-appointment-form min-w-0 rounded-[1.75rem] border border-white/10 bg-white/[0.05] p-4 shadow-2xl backdrop-blur-xl sm:rounded-[2rem] sm:p-6 md:p-8"
          >
            <div className="grid min-w-0 gap-4 sm:gap-5 md:grid-cols-2">
              <div className="min-w-0 [&_input]:w-full">
              <input name="name" autoComplete="name" minLength={3} maxLength={50} aria-label={t.name} aria-invalid={!!errors.name} aria-describedby={errors.name ? "name-error" : undefined} required placeholder={t.name} value={form.name} onChange={(e) => updateField("name", e.target.value)} className="dric-appointment-field min-w-0 rounded-2xl border border-white/10 bg-white/[0.04] px-4 py-3.5 text-base outline-none focus:border-[#003770] sm:px-5 sm:py-4" />
                {errors.name && <p id="name-error" role="alert" className="mt-2 text-sm text-red-500">{errors.name}</p>}
              </div>
              <div className="min-w-0 [&_input]:w-full">
              <input name="email" autoComplete="email" inputMode="email" maxLength={190} aria-label={t.email} aria-invalid={!!errors.email} aria-describedby={errors.email ? "email-error" : undefined} required type="email" placeholder={t.email} value={form.email} onChange={(e) => updateField("email", e.target.value)} className="dric-appointment-field min-w-0 rounded-2xl border border-white/10 bg-white/[0.04] px-4 py-3.5 text-base outline-none focus:border-[#003770] sm:px-5 sm:py-4" />
                {errors.email && <p id="email-error" role="alert" className="mt-2 text-sm text-red-500">{errors.email}</p>}
              </div>
              <div className="min-w-0 [&_input]:w-full">
                <input name="phone" type="tel" autoComplete="tel" maxLength={30} aria-invalid={!!errors.phone} aria-describedby={errors.phone ? "phone-error" : undefined} aria-label={t.phone} placeholder={t.phone} value={form.phone} onChange={(e) => updateField("phone", e.target.value)} className="dric-appointment-field min-w-0 rounded-2xl border border-white/10 bg-white/[0.04] px-4 py-3.5 text-base outline-none focus:border-[#003770] sm:px-5 sm:py-4" />
                {errors.phone && <p id="phone-error" role="alert" className="mt-2 text-sm text-red-500">{errors.phone}</p>}
              </div>

              <Select
                ref={topicRef}
                name="topic"
                required
                displayEmpty
                value={form.topic}
                onChange={(event) => updateField("topic", event.target.value)}
                inputProps={{ "aria-label": t.topic, "aria-invalid": !!errors.topic, "aria-describedby": errors.topic ? "topic-error" : undefined }}
                className="dric-appointment-field dric-appointment-topic-select"
                IconComponent={KeyboardArrowDownRoundedIcon}
                renderValue={(value) => value || t.topic}
                MenuProps={{
                  anchorOrigin: { vertical: "bottom", horizontal: "right" },
                  transformOrigin: { vertical: "top", horizontal: "right" },
                  slotProps: {
                    paper: {
                      className: "dric-regulations-filter-options dric-appointment-topic-options",
                      style: { width: topicWidth },
                    },
                    list: { "aria-label": t.topic },
                  },
                }}
              >
                <MenuItem value="">{t.topic}</MenuItem>
                {t.topics.map((topic) => (
                  <MenuItem key={topic} value={topic}>
                    <span>{topic}</span>
                    <CheckRoundedIcon className="dric-regulations-option-check" sx={{ fontSize: 18, flexShrink: 0 }} />
                  </MenuItem>
                ))}
              </Select>

              <div className="min-w-0 [&_input]:w-full">
                <input name="date" min={today || undefined} onFocus={() => setToday(appointmentLocalDate())} aria-invalid={!!errors.date} aria-describedby={errors.date ? "date-error" : undefined} aria-label={t.date} type="date" value={form.date} onChange={(e) => updateField("date", e.target.value)} className="dric-appointment-field min-w-0 rounded-2xl border border-white/10 bg-white/[0.04] px-4 py-3.5 text-base outline-none focus:border-[#003770] sm:px-5 sm:py-4" />
                {errors.date && <p id="date-error" role="alert" className="mt-2 text-sm text-red-500">{errors.date}</p>}
              </div>
            </div>

            <textarea
              name="message"
              aria-invalid={!!errors.message}
              aria-describedby={errors.message ? "message-error" : undefined}
              aria-label={t.message}
              maxLength={3000}
              required
              placeholder={t.message}
              value={form.message}
              onChange={(e) => updateField("message", e.target.value)}
              rows={6}
              className="dric-appointment-field mt-4 min-h-44 w-full min-w-0 rounded-2xl border border-white/10 bg-white/[0.04] px-4 py-3.5 text-base outline-none focus:border-[#003770] sm:mt-5 sm:px-5 sm:py-4"
            />

            {errors.message && <p id="message-error" role="alert" className="mt-2 text-sm text-red-500">{errors.message}</p>}

            <label className="mt-5 flex items-start gap-3 rounded-2xl border border-white/10 bg-white/[0.04] px-4 py-3.5 text-sm leading-6 text-white/70 sm:px-5">
              <input
                required
                name="consent"
                aria-invalid={!!errors.consent}
                aria-describedby={errors.consent ? "consent-error" : undefined}
                type="checkbox"
                checked={form.consent}
                onChange={(e) => { setForm((prev) => ({ ...prev, consent: e.target.checked })); setErrors((prev) => ({ ...prev, consent: "" })); }}
                className="mt-1 h-4 w-4 rounded border-white/30 bg-transparent accent-[#E30613]"
              />
              <span>{t.consent}</span>
            </label>

            {["topic", "timezone", "consent"].map((field) => errors[field] && (
              <p id={`${field}-error`} key={field} role="alert" className="mt-2 text-sm text-red-500">{errors[field]}</p>
            ))}

            <button
              type="submit"
              disabled={status === "sending"}
              className="dric-appointment-submit mt-5 w-full rounded-full border border-white/20 bg-[#003770] px-6 py-4 text-base font-semibold text-white shadow-[0_0_40px_rgba(0,55,112,0.18)] transition hover:scale-[1.01] hover:bg-[#E30613] sm:mt-6 sm:px-8 sm:text-lg"
            >
              {status === "sending" ? t.sending : t.button}
            </button>

            {status === "success" || status === "error" ? (
              <p
                className={`mt-4 rounded-2xl border px-4 py-3 text-sm leading-6 ${
                  status === "success"
                    ? "border-emerald-300/30 bg-emerald-400/10 text-emerald-100"
                    : "border-red-300/30 bg-red-400/10 text-red-100"
                }`}
                role="status"
              >
                {status === "success" ? t.success : t.error}
              </p>
            ) : null}
          </form>
        </div>
      </section>

      <Footer />
    </main>
  );
}
