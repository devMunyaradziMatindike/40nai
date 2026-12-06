import { fetchCategories, type Category } from "@/lib/api";

/** Fallback categories when the API is unreachable. */
export const FALLBACK_CATEGORIES: Category[] = [
  {
    id: 0,
    name: "Headphones & buds",
    slug: "headphones",
    description: "Wireless earbuds and over-ears that pair with any phone.",
    sort_order: 1,
  },
  {
    id: 0,
    name: "Shatter glass",
    slug: "glass",
    description: "Tempered screen protectors that take the hit so your display does not.",
    sort_order: 2,
  },
  {
    id: 0,
    name: "Battery replacements",
    slug: "batteries",
    description: "Fresh cells for tired handsets — fitted or ready to install.",
    sort_order: 3,
  },
  {
    id: 0,
    name: "More gear",
    slug: "more",
    description: "Chargers, cables and everyday bits that keep you going.",
    sort_order: 4,
  },
];

export async function loadCategories(): Promise<Category[]> {
  try {
    const categories = await fetchCategories();
    return categories.length > 0 ? categories : FALLBACK_CATEGORIES;
  } catch {
    return FALLBACK_CATEGORIES;
  }
}
