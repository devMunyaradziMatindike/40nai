import Image from "next/image";
import Link from "next/link";
import { Tick } from "@/components/Tick";
import type { Phone } from "@/lib/api";
import { formatUsd, INSTALMENT_MONTHS, isLikeNew, mediaUrl, monthlyUsd } from "@/lib/api";

export function PhoneCard({ phone }: { phone: Phone }) {
  const spec = [phone.color, `${phone.storage_gb}GB`].filter(Boolean).join(" · ");
  const image = mediaUrl(phone.image_url);

  return (
    <Link href={`/phones/${phone.slug}`} className="card flex h-full flex-col gap-6 px-4 py-6">
      <div className="relative mt-4 h-[190px] w-full">
        {image ? (
          <Image
            src={image}
            alt={phone.name}
            fill
            sizes="(max-width: 767px) 90vw, 30vw"
            className="object-contain"
          />
        ) : null}
      </div>

      <div className="flex flex-col gap-2">
        <div className="flex flex-col items-start gap-1">
          <span className="badge-arrow">{isLikeNew(phone) ? "Like new" : "Brand new"}</span>
          <h3 className="t-heading-md">{phone.name}</h3>
          <p className="t-body-xxs text-muted">{spec}</p>
        </div>

        <p className="t-body-xs flex items-center gap-1 font-bold">
          {phone.in_stock ? (
            <>
              <Tick size={20} />
              In stock
            </>
          ) : (
            "Out of stock"
          )}
        </p>

        <div className="flex flex-col gap-0.5">
          <p className="t-body-xxs">Phone from</p>
          <p className="flex items-baseline">
            <span className="t-heading-sm">{monthlyUsd(phone.price_usd)}</span>
            <span className="t-body-xs font-bold">/mo</span>
          </p>
          <p className="t-body-xxs flex flex-wrap items-center gap-x-1">
            <span>over {INSTALMENT_MONTHS} months.</span>
            <span>Or pay in full</span>
            <span className="t-body-xs font-bold">{formatUsd(phone.price_usd)}</span>
          </p>
        </div>
      </div>
    </Link>
  );
}
