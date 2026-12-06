/** Simple geometric mark for the Accessories offer card (no product photo yet). */
export function AccessoryArt() {
  return (
    <svg viewBox="0 0 120 160" className="h-full w-full" aria-hidden>
      {/* Earbud stem */}
      <rect x="48" y="28" width="24" height="72" rx="12" fill="currentColor" opacity="0.9" />
      {/* Bud tip */}
      <ellipse cx="60" cy="28" rx="22" ry="18" fill="currentColor" />
      {/* Inner highlight */}
      <ellipse cx="54" cy="22" rx="8" ry="6" fill="#34ef5a" opacity="0.85" />
      {/* Cap / charging tip */}
      <rect x="52" y="100" width="16" height="28" rx="4" fill="currentColor" opacity="0.55" />
      <rect x="50" y="126" width="20" height="8" rx="2" fill="#34ef5a" />
    </svg>
  );
}
