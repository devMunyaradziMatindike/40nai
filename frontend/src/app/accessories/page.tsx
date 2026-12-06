import type { Metadata } from "next";
import Link from "next/link";
import { loadCategories } from "@/lib/accessories";
import { fetchAccessories, formatUsd, mediaUrl, type Accessory } from "@/lib/api";
import Image from "next/image";

export const metadata: Metadata = {
  title: "Accessories",
  description:
    "Headphones, shatter glass, battery replacements and more for Zimbabwe. Clear USD prices.",
};

export default async function AccessoriesPage() {
  const [categories, accessories] = await Promise.all([
    loadCategories(),
    fetchAccessories().catch(() => [] as Accessory[]),
  ]);

  const byCategory = new Map<string, Accessory[]>();
  for (const item of accessories) {
    const slug = item.category?.slug;
    if (!slug) continue;
    const list = byCategory.get(slug) ?? [];
    list.push(item);
    byCategory.set(slug, list);
  }

  return (
    <div className="bg-canvas">
      <section className="section">
        <div className="wrap flex flex-col items-start gap-6">
          <p className="t-body-sm font-bold uppercase tracking-wide text-muted">Accessories</p>
          <h1 className="t-display-xl max-w-[720px] text-balance">
            Gear that protects and powers your phone
          </h1>
          <p className="t-body-md max-w-[560px]">
            Headphones and buds, tempered shatter glass, battery replacements and everyday
            chargers — clear prices in US dollars.
          </p>
        </div>
      </section>

      <section className="section border-t border-line pt-0">
        <div className="wrap flex flex-col gap-10">
          {categories.map((category) => {
            const items = byCategory.get(category.slug) ?? [];

            return (
              <article
                key={category.slug}
                id={category.slug}
                className="scroll-mt-24"
              >
                <div className="accessory-card accessory-card-lg mb-2">
                  <h2 className="accessory-card-title">{category.name}</h2>
                  {category.description && (
                    <p className="accessory-card-blurb">{category.description}</p>
                  )}
                </div>

                {items.length > 0 ? (
                  <ul className="grid gap-2 sm:grid-cols-2 lg:grid-cols-3">
                    {items.map((item) => {
                      const image = mediaUrl(item.image_url);
                      return (
                        <li key={item.slug} className="bg-paper p-6">
                          {image && (
                            <div className="relative mb-4 h-28 w-full">
                              <Image
                                src={image}
                                alt=""
                                fill
                                sizes="200px"
                                className="object-contain"
                              />
                            </div>
                          )}
                          <p className="t-heading-md">{item.name}</p>
                          {item.brand && (
                            <p className="t-body-sm mt-1 text-muted">{item.brand}</p>
                          )}
                          {item.description && (
                            <p className="t-body-sm mt-3 text-muted">{item.description}</p>
                          )}
                          <p className="t-heading-md mt-4">{formatUsd(item.price_usd)}</p>
                        </li>
                      );
                    })}
                  </ul>
                ) : (
                  <p className="t-body-sm px-1 text-muted">
                    No products in this category yet.{" "}
                    <Link href="/phones" className="underline">
                      Browse phones
                    </Link>
                    .
                  </p>
                )}
              </article>
            );
          })}
        </div>
      </section>
    </div>
  );
}
