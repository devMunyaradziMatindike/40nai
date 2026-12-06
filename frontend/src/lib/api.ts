const API_URL = process.env.NEXT_PUBLIC_API_URL ?? "http://localhost:8000/api";
const API_ORIGIN = API_URL.replace(/\/api\/?$/, "");

/** Resolve product image paths from the API (storage uploads or local public assets). */
export function mediaUrl(path: string | null | undefined): string | null {
  if (!path) return null;
  if (path.startsWith("http://") || path.startsWith("https://")) return path;
  if (path.startsWith("/phones/") || path.startsWith("/accessories/")) return path;
  if (path.startsWith("/storage/")) return `${API_ORIGIN}${path}`;
  return `${API_ORIGIN}/storage/${path.replace(/^\//, "")}`;
}

export type Phone = {
  id: number;
  name: string;
  slug: string;
  brand: string;
  condition: "new" | "refurbished" | string;
  price_usd: string;
  storage_gb: number;
  color: string | null;
  description: string | null;
  image_url: string | null;
  featured: boolean;
  in_stock: boolean;
};

export type Category = {
  id: number;
  name: string;
  slug: string;
  description: string | null;
  sort_order: number;
  accessories?: Accessory[];
};

export type Accessory = {
  id: number;
  category_id: number;
  name: string;
  slug: string;
  brand: string | null;
  price_usd: string;
  description: string | null;
  image_url: string | null;
  featured: boolean;
  in_stock: boolean;
  category?: Pick<Category, "id" | "name" | "slug">;
};

async function getJson<T>(path: string, init?: RequestInit): Promise<T> {
  const res = await fetch(`${API_URL}${path}`, {
    ...init,
    headers: {
      Accept: "application/json",
      ...(init?.headers ?? {}),
    },
    next: { revalidate: 30 },
  });

  if (!res.ok) {
    throw new Error(`API ${path} failed: ${res.status}`);
  }

  return res.json() as Promise<T>;
}

export async function fetchPhones(params?: {
  featured?: boolean;
}): Promise<Phone[]> {
  const query = params?.featured ? "?featured=1" : "";
  const json = await getJson<{ data: Phone[] }>(`/phones${query}`);
  return json.data;
}

export async function fetchPhone(slug: string): Promise<Phone> {
  const json = await getJson<{ data: Phone }>(`/phones/${slug}`);
  return json.data;
}

export async function fetchCategories(): Promise<Category[]> {
  const json = await getJson<{ data: Category[] }>("/categories");
  return json.data;
}

export async function fetchCategory(slug: string): Promise<Category> {
  const json = await getJson<{ data: Category }>(`/categories/${slug}`);
  return json.data;
}

export async function fetchAccessories(params?: {
  category?: string;
  featured?: boolean;
}): Promise<Accessory[]> {
  const query = new URLSearchParams();
  if (params?.category) query.set("category", params.category);
  if (params?.featured) query.set("featured", "1");
  const suffix = query.size ? `?${query}` : "";
  const json = await getJson<{ data: Accessory[] }>(`/accessories${suffix}`);
  return json.data;
}

export function formatUsd(value: string | number): string {
  const n = typeof value === "string" ? Number(value) : value;
  return new Intl.NumberFormat("en-US", {
    style: "currency",
    currency: "USD",
    maximumFractionDigits: 0,
  }).format(n);
}

/** How many months a phone's price is split over for the "from /mo" figure. */
export const INSTALMENT_MONTHS = 24;

/** A phone's monthly price: the full price split evenly, e.g. "$49.96". */
export function monthlyUsd(price: string | number): string {
  const n = typeof price === "string" ? Number(price) : price;
  return `$${(n / INSTALMENT_MONTHS).toFixed(2)}`;
}

export function isLikeNew(phone: Phone): boolean {
  return phone.condition === "refurbished";
}
