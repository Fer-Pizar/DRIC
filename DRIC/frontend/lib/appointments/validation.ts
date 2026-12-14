export type AppointmentFields = {
  name: string;
  email: string;
  phone: string;
  topic: string;
  date: string;
  message: string;
  consent: boolean;
};

export function appointmentLocalDate(now = new Date()): string {
  return `${now.getFullYear()}-${String(now.getMonth() + 1).padStart(2, "0")}-${String(now.getDate()).padStart(2, "0")}`;
}

type ValidationKey = "nameRequired" | "nameLength" | "nameInvalid" | "emailRequired" | "emailInvalid" | "phoneInvalid" | "topicRequired" | "dateInvalid" | "datePast" | "messageRequired" | "messageLength" | "messageInvalid" | "consentRequired";

const invalidTextSequence = /--|''/;

export function validateAppointment(form: AppointmentFields, topics: readonly string[], today = appointmentLocalDate()) {
  const errors: Record<string, ValidationKey> = {};
  const name = form.name.trim().normalize("NFC");
  const nameLength = Array.from(name).length;
  if (!name) errors.name = "nameRequired";
  else if (nameLength < 3 || nameLength > 50) errors.name = "nameLength";
  else if (!/^\p{L}[\p{L}\p{M}]*(?: +\p{L}[\p{L}\p{M}]*)*$/u.test(name)) errors.name = "nameInvalid";

  const email = form.email.trim();
  if (!email) errors.email = "emailRequired";
  else if (email.length > 190 || invalidTextSequence.test(email) || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) errors.email = "emailInvalid";

  const phone = form.phone.trim();
  if (phone && (phone.length > 30 || invalidTextSequence.test(phone) || !/^(?=(?:\D*\d){7,15}\D*$)\+?[0-9 ()-]+$/.test(phone))) errors.phone = "phoneInvalid";
  if (!topics.includes(form.topic)) errors.topic = "topicRequired";

  if (form.date) {
    const parsed = new Date(`${form.date}T12:00:00Z`);
    if (!/^\d{4}-\d{2}-\d{2}$/.test(form.date) || !Number.isFinite(parsed.getTime()) || parsed.toISOString().slice(0, 10) !== form.date) errors.date = "dateInvalid";
    else if (form.date < today) errors.date = "datePast";
  }

  const message = form.message.trim();
  if (!message) errors.message = "messageRequired";
  else if (Array.from(message).length > 3000) errors.message = "messageLength";
  else if (invalidTextSequence.test(message)) errors.message = "messageInvalid";
  if (!form.consent) errors.consent = "consentRequired";
  return errors;
}
