import Image from "next/image";
import Link from "next/link";
import type { CSSProperties, ReactNode } from "react";
import { AccessoryArt } from "@/components/AccessoryArt";

type Props = {
  phonesSub: string;
  accessoriesSub: string;
  likeNewSub: string;
  phoneImage: string | null;
  likeNewImage: string | null;
};

type Offer = {
  href: string;
  title: string;
  sub: string;
  cta: string;
  art: ReactNode;
};

function PhoneArt({
  src,
  variant,
  delay,
}: {
  src: string | null;
  variant: "crop" | "whole";
  delay: string;
}) {
  if (!src) return null;
  return (
    <div
      className={`offer-art offer-art-${variant}`}
      style={{ "--art-delay": delay } as CSSProperties}
    >
      <Image src={src} alt="" fill sizes="180px" className="object-contain object-top" />
    </div>
  );
}

/** Split homepage masthead: campaign panel on the left, three offers on the right. */
export function Masthead({
  phonesSub,
  accessoriesSub,
  likeNewSub,
  phoneImage,
  likeNewImage,
}: Props) {
  const offers: Offer[] = [
    {
      href: "/phones",
      title: "Phones",
      sub: phonesSub,
      cta: "Shop phones",
      art: <PhoneArt src={phoneImage} variant="crop" delay="0.525s" />,
    },
    {
      href: "/accessories",
      title: "Accessories",
      sub: accessoriesSub,
      cta: "Shop accessories",
      art: (
        <div
          className="offer-art offer-art-accessory"
          style={{ "--art-delay": "0.645s" } as CSSProperties}
        >
          <AccessoryArt />
        </div>
      ),
    },
    {
      href: "/phones?condition=refurbished",
      title: "Like new",
      sub: likeNewSub,
      cta: "Shop like new",
      art: <PhoneArt src={likeNewImage} variant="whole" delay="0.765s" />,
    },
  ];

  return (
    <section className="masthead" aria-labelledby="main-title">
      <div className="masthead-intro">
        <div className="masthead-arrow">
          <span className="masthead-arrow-shape" aria-hidden />
          <h1 id="main-title" className="masthead-title">
            <span className="t-display-lg">No lock-in.</span>
            <span className="t-display-md text-balance">Phones. Accessories. Clear prices.</span>
          </h1>
        </div>
        <div className="masthead-cta">
          <p className="masthead-sub">Phones and accessories for Zimbabwe</p>
          <Link href="/phones" className="btn masthead-shop">
            Shop phones
          </Link>
          <span className="masthead-down" aria-hidden />
        </div>
      </div>

      <div className="masthead-offers">
        <div className="masthead-cards">
          {offers.map((offer) => (
            <Link key={offer.title} href={offer.href} className="offer-card">
              <span className="offer-fill" aria-hidden />
              <div className="offer-text">
                <span className="offer-title">{offer.title}</span>
                <span className="offer-sub">{offer.sub}</span>
                <span className="offer-cta" aria-hidden>
                  <span className="btn btn-sm btn-inverted">{offer.cta}</span>
                </span>
              </div>
              <div className="offer-media">{offer.art}</div>
            </Link>
          ))}
        </div>
        <div className="masthead-actions">
          <Link href="/phones" className="btn btn-inverted">
            See all phones
          </Link>
          <Link href="/accessories" className="btn btn-inverted">
            Shop accessories
          </Link>
        </div>
      </div>
    </section>
  );
}
