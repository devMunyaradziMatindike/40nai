import type { Metadata } from "next";
import Image from "next/image";
import Link from "next/link";
import { notFound } from "next/navigation";
import { Tick } from "@/components/Tick";
import {
  fetchPhone,
  formatUsd,
  INSTALMENT_MONTHS,
  isLikeNew,
  mediaUrl,
  monthlyUsd,
} from "@/lib/api";

type Props = { params: Promise<{ slug: string }> };

export async function generateMetadata({ params }: Props): Promise<Metadata> {
  try {
    const { slug } = await params;
    const phone = await fetchPhone(slug);
    return { title: phone.name, description: phone.description ?? undefined };
  } catch {
    return { title: "Phone" };
  }
}

export default async function PhoneDetailPage({ params }: Props) {
  const { slug } = await params;
  let phone;
  try {
    phone = await fetchPhone(slug);
  } catch {
    notFound();
  }

  const spec = [phone.color, `${phone.storage_gb}GB`].filter(Boolean).join(" · ");
  const image = mediaUrl(phone.image_url);

  return (
    <div className="section bg-canvas">
      <div className="wrap grid gap-2 lg:grid-cols-2">
        <div className="card relative aspect-square">
          {image ? (
            <Image
              src={image}
              alt={phone.name}
              fill
              preload
              sizes="(max-width: 1023px) 100vw, 50vw"
              className="object-contain p-10 lg:p-16"
            />
          ) : null}
        </div>

        <div className="card flex flex-col items-start gap-6 px-4 py-6 md:p-8 lg:p-12">
          <div className="flex flex-col items-start gap-2">
            <span className="badge-arrow">{isLikeNew(phone) ? "Like new" : "Brand new"}</span>
            <h1 className="t-display-md">{phone.name}</h1>
            <p className="t-body-md text-muted">{spec}</p>
          </div>

          <p className="t-body-sm flex items-center gap-1 font-bold">
            {phone.in_stock ? (
              <>
                <Tick size={20} />
                In stock
              </>
            ) : (
              "Out of stock"
            )}
          </p>

          <div className="flex flex-col gap-1">
            <p className="t-body-xs">Phone from</p>
            <p className="flex items-baseline gap-1">
              <span className="t-heading-xl">{monthlyUsd(phone.price_usd)}</span>
              <span className="t-body-md font-bold">/mo</span>
            </p>
            <p className="t-body-xs">
              over {INSTALMENT_MONTHS} months. Or pay in full{" "}
              <span className="t-body-sm font-bold">{formatUsd(phone.price_usd)}</span>
            </p>
          </div>

          {phone.description && <p className="t-body-md max-w-md">{phone.description}</p>}

          <div className="mt-auto flex flex-wrap gap-2 pt-2">
            <Link href="/accessories" className="btn">
              Add accessories
            </Link>
            <Link href="/phones" className="btn btn-outline">
              Back to phones
            </Link>
          </div>
        </div>
      </div>
    </div>
  );
}
