import Image from "next/image";
import Link from "next/link";
import { AccessoriesGrid } from "@/components/AccessoriesGrid";
import { Masthead } from "@/components/Masthead";
import { PaymentMethods } from "@/components/PaymentMethods";
import { PhoneGrid } from "@/components/PhoneGrid";
import { PromoBanner } from "@/components/PromoBanner";
import { TileCarousel } from "@/components/TileCarousel";
import {
  fetchPhones,
  formatUsd,
  isLikeNew,
  mediaUrl,
  monthlyUsd,
  type Phone,
} from "@/lib/api";

/** The phone promoted in the banner under the phone grid. Hidden if it is not in the catalogue. */
const PROMO_PHONE = { slug: "samsung-s26-ultra-buds-bundle", cta: "See the bundle" };

const reasons = [
  {
    title: "Clear prices",
    body: "Prices in US dollars, shown up front. What you see is what you pay.",
  },
  {
    title: "No contracts",
    body: "Buy a phone or accessory outright. No network lock-in from us.",
  },
  {
    title: "Pay your way",
    body: "Visa, Mastercard, EcoCash, O'mari, InnBucks or cash on delivery.",
  },
  {
    title: "Phones and gear",
    body: "Handsets plus headphones, shatter glass and battery replacements.",
  },
  {
    title: "New or like new",
    body: "Choose a brand-new flagship or a like-new one.",
  },
  {
    title: "Built for Zimbabwe",
    body: "Local delivery and payment methods you already use.",
  },
];

const signposts = [
  { heading: "Not sure which phone to pick?", cta: "Compare phones", href: "/phones" },
  { heading: "Need glass, buds or a battery?", cta: "Shop accessories", href: "/accessories" },
];

function lowestPrice(items: { price_usd: string }[]): string | null {
  if (items.length === 0) return null;
  return formatUsd(Math.min(...items.map((item) => Number(item.price_usd))));
}

export default async function HomePage() {
  let phones: Phone[] = [];

  try {
    phones = await fetchPhones();
  } catch {
    phones = [];
  }

  const newPhones = phones.filter((phone) => !isLikeNew(phone));
  const likeNewPhones = phones.filter(isLikeNew);
  const promoPhone = phones.find((phone) => phone.slug === PROMO_PHONE.slug);

  const newFrom = lowestPrice(newPhones);
  const likeNewFrom = lowestPrice(likeNewPhones);

  return (
    <>
      <Masthead
        phonesSub={newFrom ? `New phones from ${newFrom}` : "The latest flagships"}
        accessoriesSub="Buds · glass · batteries"
        likeNewSub={likeNewFrom ? `Like-new phones from ${likeNewFrom}` : "Pre-owned, like new"}
        phoneImage={mediaUrl(newPhones[0]?.image_url)}
        likeNewImage={mediaUrl(likeNewPhones[0]?.image_url)}
      />

      <PhoneGrid phones={phones} />

      {promoPhone && (
        <div className="bg-canvas px-4 pb-12 md:px-6 lg:px-8">
          <PromoBanner
            href={`/phones/${promoPhone.slug}`}
            headline={`From ${monthlyUsd(promoPhone.price_usd)}/mo`}
            lines={[promoPhone.name, `Or ${formatUsd(promoPhone.price_usd)} in full.`]}
            cta={PROMO_PHONE.cta}
          >
            {mediaUrl(promoPhone.image_url) && (
              <Image
                src={mediaUrl(promoPhone.image_url)!}
                alt=""
                fill
                sizes="300px"
                className="object-contain p-5"
              />
            )}
          </PromoBanner>
        </div>
      )}

      <AccessoriesGrid />

      <section id="why" className="section bg-ink text-white">
        <div className="wrap flex flex-col items-center gap-8">
          <h2 className="t-display-lg max-w-[680px] text-center">
            Fair prices. Real gear.
          </h2>
          <Link href="/phones" className="btn btn-sm btn-inverted">
            Shop phones
          </Link>
          <TileCarousel label="Why choose 4onai" tiles={reasons} />
        </div>
      </section>

      <PaymentMethods />

      <section id="help" className="section bg-canvas">
        <div className="wrap flex flex-col items-center gap-8">
          <h2 className="t-display-md text-center">Need a hand?</h2>
          <div className="signposts">
            {signposts.map((signpost) => (
              <div key={signpost.href} className="signpost">
                <p className="signpost-heading">{signpost.heading}</p>
                <div className="signpost-foot">
                  <Link href={signpost.href} className="btn btn-sm signpost-link">
                    {signpost.cta}
                  </Link>
                </div>
                <span className="signpost-tag" aria-hidden />
              </div>
            ))}
          </div>
        </div>
      </section>
    </>
  );
}
