"use client";

import { useEffect, useRef, useState } from "react";

type Tile = { title: string; body: string };

function ArrowIcon({ flip = false }: { flip?: boolean }) {
  return (
    <svg
      viewBox="0 0 24 24"
      width="32"
      height="32"
      fill="none"
      stroke="currentColor"
      strokeWidth="3"
      strokeLinecap="square"
      className={flip ? "rotate-180" : undefined}
      aria-hidden
    >
      <path d="M4 12h15M13 5.5l6.5 6.5-6.5 6.5" />
    </svg>
  );
}

/** A row of tiles that scrolls sideways, with arrows when there is more to see. */
export function TileCarousel({ label, tiles }: { label: string; tiles: Tile[] }) {
  const viewport = useRef<HTMLUListElement>(null);
  const [atStart, setAtStart] = useState(true);
  const [atEnd, setAtEnd] = useState(true);

  useEffect(() => {
    const el = viewport.current;
    if (!el) return;

    const update = () => {
      setAtStart(el.scrollLeft <= 1);
      setAtEnd(el.scrollLeft + el.clientWidth >= el.scrollWidth - 1);
    };

    // The observer fires once on observe, which sets the initial arrow state.
    const observer = new ResizeObserver(update);
    observer.observe(el);
    el.addEventListener("scroll", update, { passive: true });

    return () => {
      observer.disconnect();
      el.removeEventListener("scroll", update);
    };
  }, []);

  function step(direction: 1 | -1) {
    const el = viewport.current;
    if (!el) return;
    const tileWidth = el.firstElementChild?.getBoundingClientRect().width ?? el.clientWidth;
    el.scrollBy({ left: direction * tileWidth, behavior: "smooth" });
  }

  return (
    <div className="tiles">
      <ul ref={viewport} aria-label={label} className="tiles-viewport">
        {tiles.map((tile) => (
          <li key={tile.title} className="tile">
            <span className="t-heading-lg">{tile.title}</span>
            <span className="t-body-sm">{tile.body}</span>
          </li>
        ))}
      </ul>
      <button
        type="button"
        aria-label="Show previous"
        hidden={atStart}
        className="tiles-arrow tiles-arrow-prev"
        onClick={() => step(-1)}
      >
        <ArrowIcon flip />
      </button>
      <button
        type="button"
        aria-label="Show next"
        hidden={atEnd}
        className="tiles-arrow tiles-arrow-next"
        onClick={() => step(1)}
      >
        <ArrowIcon />
      </button>
    </div>
  );
}
