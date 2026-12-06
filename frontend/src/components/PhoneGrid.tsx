"use client";

import Link from "next/link";
import { useState } from "react";
import { PhoneCard } from "@/components/PhoneCard";
import { Tick } from "@/components/Tick";
import { isLikeNew, type Phone } from "@/lib/api";

const tabs = [
  { id: "new", label: "New" },
  { id: "refurbished", label: "Like new" },
] as const;

type TabId = (typeof tabs)[number]["id"];

const usps = ["Spread the cost", "Pay in full", "EcoCash ready", "Zimbabwe delivery"];

/** How many phones the homepage shows per tab. */
const SHOWN = 3;

export function PhoneGrid({ phones }: { phones: Phone[] }) {
  const [tab, setTab] = useState<TabId>("new");

  const matching = phones.filter((phone) => isLikeNew(phone) === (tab === "refurbished"));
  const shown = matching.slice(0, SHOWN);

  function onTabKey(event: React.KeyboardEvent) {
    if (event.key !== "ArrowLeft" && event.key !== "ArrowRight") return;
    const next = tab === "new" ? "refurbished" : "new";
    setTab(next);
    document.getElementById(`phone-grid-${next}-tab`)?.focus();
  }

  return (
    <section aria-labelledby="phone-grid-heading" className="section bg-canvas">
      <div className="wrap flex flex-col items-start gap-8">
        <h2 id="phone-grid-heading" className="t-display-xl max-w-[680px] text-balance">
          Brand new or like new?
        </h2>
        <p className="t-body-md">New and like-new phones</p>

        <div className="flex w-full flex-col gap-8 lg:flex-row-reverse lg:items-center lg:gap-2">
          <div
            role="tablist"
            aria-label="Phone condition"
            className="switcher lg:w-[calc((100%-16px)/3)] lg:flex-none"
            onKeyDown={onTabKey}
          >
            {tabs.map((item) => (
              <button
                key={item.id}
                type="button"
                role="tab"
                id={`phone-grid-${item.id}-tab`}
                aria-selected={tab === item.id}
                aria-controls="phone-grid-panel"
                tabIndex={tab === item.id ? 0 : -1}
                className="switcher-item"
                onClick={() => setTab(item.id)}
              >
                {item.label}
              </button>
            ))}
          </div>
          <ul className="flex flex-wrap gap-x-1 gap-y-3 lg:mr-2 lg:flex-1 lg:gap-x-2">
            {usps.map((usp) => (
              <li key={usp} className="flex w-[calc(50%-2px)] items-start gap-2 lg:w-auto lg:items-center">
                <Tick />
                <span className="t-body-sm font-bold lg:text-[17px] lg:leading-[17px]">{usp}</span>
              </li>
            ))}
          </ul>
        </div>

        <div
          role="tabpanel"
          id="phone-grid-panel"
          aria-labelledby={`phone-grid-${tab}-tab`}
          className="grid w-full gap-2 md:grid-cols-3"
        >
          {shown.map((phone) => (
            <PhoneCard key={phone.id} phone={phone} />
          ))}
          {shown.length === 0 && (
            <p className="t-body-md md:col-span-3">
              {phones.length === 0
                ? "Phones could not be loaded. Is the Laravel API running on port 8000?"
                : tab === "refurbished"
                  ? "No like-new phones right now."
                  : "No new phones right now."}
            </p>
          )}
        </div>

        <div className="flex w-full justify-center">
          <Link href={tab === "refurbished" ? "/phones?condition=refurbished" : "/phones"} className="btn">
            {tab === "refurbished" ? "See all like-new phones" : "See all phones"}
          </Link>
        </div>
      </div>
    </section>
  );
}
