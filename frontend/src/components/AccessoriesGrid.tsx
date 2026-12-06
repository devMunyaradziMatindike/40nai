import Link from "next/link";
import { Tick } from "@/components/Tick";
import { loadCategories } from "@/lib/accessories";

const usps = ["Fits popular phones", "Clear USD prices", "EcoCash ready", "Zimbabwe delivery"];

/** Homepage strip of accessory categories. */
export async function AccessoriesGrid() {
  const categories = await loadCategories();

  return (
    <section id="accessories" aria-labelledby="accessories-heading" className="section bg-canvas">
      <div className="wrap flex flex-col items-start gap-8">
        <h2 id="accessories-heading" className="t-display-xl max-w-[680px] text-balance">
          Headphones. Glass. Batteries.
        </h2>
        <p className="t-body-md">Accessories that protect and power your phone</p>

        <ul className="flex flex-wrap gap-x-1 gap-y-3">
          {usps.map((usp) => (
            <li key={usp} className="flex w-[calc(50%-2px)] items-start gap-2 lg:w-auto lg:items-center">
              <Tick />
              <span className="t-body-sm font-bold lg:text-[17px] lg:leading-[17px]">{usp}</span>
            </li>
          ))}
        </ul>

        <div className="grid w-full gap-2 sm:grid-cols-2 lg:grid-cols-4">
          {categories.map((category) => (
            <Link
              key={category.slug}
              href={`/accessories#${category.slug}`}
              className="accessory-card"
            >
              <span className="accessory-card-title">{category.name}</span>
              <span className="accessory-card-blurb">{category.description}</span>
              <span className="accessory-card-cta">Shop {category.name.toLowerCase()}</span>
            </Link>
          ))}
        </div>

        <Link href="/accessories" className="btn">
          See all accessories
        </Link>
      </div>
    </section>
  );
}
