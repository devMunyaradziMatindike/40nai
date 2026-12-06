import type { Metadata } from "next";
import Link from "next/link";
import { PhoneCard } from "@/components/PhoneCard";
import { fetchPhones, isLikeNew, type Phone } from "@/lib/api";

export const metadata: Metadata = {
  title: "Phones",
  description: "Brand new and like new phones on 4onai — delivered in Zimbabwe.",
};

const filters = [
  { condition: undefined, label: "All", href: "/phones", heading: "Phones" },
  { condition: "new", label: "New", href: "/phones?condition=new", heading: "New phones" },
  {
    condition: "refurbished",
    label: "Like new",
    href: "/phones?condition=refurbished",
    heading: "Like-new phones",
  },
] as const;

type Props = {
  searchParams: Promise<{ condition?: string | string[] }>;
};

export default async function PhonesPage({ searchParams }: Props) {
  const { condition } = await searchParams;
  const active = filters.find((filter) => filter.condition === condition) ?? filters[0];

  let phones: Phone[] = [];
  let loaded = true;
  try {
    phones = await fetchPhones();
  } catch {
    loaded = false;
  }

  const shown = active.condition
    ? phones.filter((phone) => isLikeNew(phone) === (active.condition === "refurbished"))
    : phones;

  return (
    <div className="section bg-canvas">
      <div className="wrap flex flex-col items-start gap-8">
        <h1 className="t-display-lg">{active.heading}</h1>
        <p className="t-body-md">Monthly or in full. Clear prices in US dollars.</p>

        <nav aria-label="Phone condition" className="switcher lg:w-[calc((100%-16px)/3)]">
          {filters.map((filter) => (
            <Link
              key={filter.label}
              href={filter.href}
              aria-current={filter === active ? "page" : undefined}
              className="switcher-item"
            >
              {filter.label}
            </Link>
          ))}
        </nav>

        <div className="grid w-full gap-2 md:grid-cols-2 lg:grid-cols-3">
          {shown.map((phone) => (
            <PhoneCard key={phone.id} phone={phone} />
          ))}
        </div>

        {shown.length === 0 && (
          <p className="t-body-md">
            {loaded
              ? "No phones here right now."
              : "No phones loaded. Is the Laravel API running on port 8000?"}
          </p>
        )}
      </div>
    </div>
  );
}
