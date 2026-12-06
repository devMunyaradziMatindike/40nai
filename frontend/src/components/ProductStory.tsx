"use client";

import Image from "next/image";
import Link from "next/link";
import { useEffect, useRef, useState } from "react";
import gsap from "gsap";
import { ScrollTrigger } from "gsap/ScrollTrigger";

gsap.registerPlugin(ScrollTrigger);

const CHAPTERS = [
  {
    id: "01",
    title: "Samsung Galaxy S26 Ultra",
    body: "Real flagship hardware — S Pen, pro cameras, and all-day power for Zimbabwe roads and EcoCash taps.",
  },
  {
    id: "02",
    title: "Turn it in the light",
    body: "Scroll to scrub the product film. Same energy as an Apple launch page — your scroll is the timeline.",
  },
  {
    id: "03",
    title: "Pair the stack",
    body: "Phone, Pro Max alternate, and Buds — the gear people actually want, side by side.",
  },
  {
    id: "04",
    title: "iPhone 18 Pro Max ready",
    body: "Lock it in with a 4onai plan. Fair USD pricing, EcoCash checkout next.",
  },
];

export function ProductStory() {
  const rootRef = useRef<HTMLElement>(null);
  const stageRef = useRef<HTMLDivElement>(null);
  const [active, setActive] = useState(0);
  const [reduced, setReduced] = useState(false);

  useEffect(() => {
    const mq = window.matchMedia("(prefers-reduced-motion: reduce)");
    const update = () => setReduced(mq.matches);
    update();
    mq.addEventListener("change", update);
    return () => mq.removeEventListener("change", update);
  }, []);

  useEffect(() => {
    if (reduced) return;
    const root = rootRef.current;
    const stage = stageRef.current;
    if (!root || !stage) return;

    const hero = stage.querySelector<HTMLElement>(".ps-hero-shot");
    const alt = stage.querySelector<HTMLElement>(".ps-alt-shot");
    const buds = stage.querySelector<HTMLElement>(".ps-buds-shot");
    const max = stage.querySelector<HTMLElement>(".ps-max-shot");

    gsap.set(stage, { transformPerspective: 1000 });
    gsap.set([alt, buds, max].filter(Boolean), { autoAlpha: 0, scale: 0.85 });

    const tl = gsap.timeline({
      scrollTrigger: {
        trigger: root,
        start: "top top",
        end: "bottom bottom",
        scrub: 1,
        pin: ".ps-stage",
        anticipatePin: 1,
        onUpdate: (self) => {
          const p = self.progress;
          if (p < 0.22) setActive(0);
          else if (p < 0.48) setActive(1);
          else if (p < 0.78) setActive(2);
          else setActive(3);
        },
      },
    });

    // Ch1 — settle S26 Ultra
    tl.fromTo(
      hero,
      { autoAlpha: 0, scale: 0.7, rotateY: -24, y: 60 },
      { autoAlpha: 1, scale: 1, rotateY: -6, y: 0, duration: 1.1, ease: "power2.out" },
      0,
    );

    // Ch2 — scrub turn (Apple film feel)
    tl.to(hero, { rotateY: 22, rotateX: -4, scale: 1.06, duration: 1.3, ease: "none" }, 1.0);

    // Ch3 — explode / stack reveal with real companion photos
    tl.to(hero, { rotateY: 8, scale: 0.92, x: -40, duration: 0.5, ease: "power1.inOut" }, 2.4);
    tl.to(
      alt,
      { autoAlpha: 1, scale: 1, x: 110, y: -70, rotateZ: 8, duration: 0.9, ease: "power2.out" },
      2.5,
    );
    tl.to(
      buds,
      { autoAlpha: 1, scale: 1, x: -120, y: 90, rotateZ: -6, duration: 0.9, ease: "power2.out" },
      2.55,
    );
    tl.to(
      max,
      { autoAlpha: 1, scale: 1, x: 90, y: 110, rotateZ: 4, duration: 0.9, ease: "power2.out" },
      2.6,
    );

    // Ch4 — reassemble focus on Pro Max path
    tl.to([alt, buds], { autoAlpha: 0.35, scale: 0.9, duration: 0.7, ease: "power1.inOut" }, 3.6);
    tl.to(max, { autoAlpha: 1, scale: 1.08, x: 40, y: 20, rotateZ: 0, duration: 0.8, ease: "power2.out" }, 3.65);
    tl.to(hero, { scale: 0.88, x: -70, rotateY: -10, duration: 0.8, ease: "power2.out" }, 3.65);

    return () => {
      tl.scrollTrigger?.kill();
      tl.kill();
      ScrollTrigger.getAll().forEach((t) => t.kill());
    };
  }, [reduced]);

  return (
    <section
      ref={rootRef}
      id="product-story"
      className="ps-root relative bg-ink text-paper"
      aria-label="Product story"
    >
      <div className={reduced ? "min-h-screen" : "h-[420vh]"}>
        <div className="ps-stage relative flex h-screen w-full items-center overflow-hidden">
          <div className="pointer-events-none absolute inset-0 noise opacity-40" />
          <div className="pointer-events-none absolute -left-20 top-1/4 h-72 w-72 rounded-full bg-accent/15 blur-3xl" />
          <div className="pointer-events-none absolute -right-16 bottom-1/4 h-80 w-80 rounded-full bg-accent-deep/10 blur-3xl" />

          <div className="relative z-10 mx-auto grid w-full max-w-6xl grid-cols-1 items-center gap-10 px-4 sm:px-6 lg:grid-cols-[1fr_1.15fr]">
            <div className="relative">
              <p className="text-whisper-loud uppercase text-accent">Scroll to explore</p>
              <div className="relative mt-4 min-h-[200px]">
                {reduced ? (
                  <div className="space-y-8">
                    {CHAPTERS.map((ch) => (
                      <div key={ch.id}>
                        <p className="text-murmur text-accent">{ch.id}</p>
                        <h2 className="mt-2 text-louder">{ch.title}</h2>
                        <p className="mt-3 max-w-md text-speak text-paper/70">{ch.body}</p>
                      </div>
                    ))}
                  </div>
                ) : (
                  CHAPTERS.map((ch, i) => (
                    <div
                      key={ch.id}
                      className={`transition-opacity duration-300 ${
                        i === 0 ? "relative" : "absolute inset-0"
                      } ${active === i ? "opacity-100" : "pointer-events-none opacity-0"}`}
                      aria-hidden={active !== i}
                    >
                      <p className="text-murmur text-accent">{ch.id}</p>
                      <h2 className="mt-2 text-shout">{ch.title}</h2>
                      <p className="mt-3 max-w-md text-loud text-paper/70">{ch.body}</p>
                    </div>
                  ))
                )}
              </div>

              <div
                className={`mt-8 flex flex-wrap gap-3 transition-opacity duration-300 ${
                  active === 3 || reduced ? "opacity-100" : "opacity-0"
                }`}
              >
                <Link
                  href="/phones/samsung-galaxy-s26-ultra"
                  className="rounded-full bg-accent px-6 py-3 text-speak-up text-ink transition hover:bg-accent-deep"
                >
                  S26 Ultra
                </Link>
                <Link
                  href="/phones/iphone-18-pro-max"
                  className="rounded-full border border-paper/25 px-6 py-3 text-speak-up text-paper transition hover:border-accent"
                >
                  iPhone 18 Pro Max
                </Link>
              </div>
            </div>

            {/* Real product photos — scrubbed / stacked */}
            <div className="flex justify-center lg:justify-end">
              <div
                ref={stageRef}
                className="relative h-[460px] w-full max-w-[420px] [transform-style:preserve-3d]"
              >
                <div className="ps-hero-shot absolute inset-0 flex items-center justify-center [transform-style:preserve-3d]">
                  <div className="relative h-full w-[280px]">
                    <Image
                      src="/phones/samsung-s26-ultra.jpg"
                      alt="Samsung Galaxy S26 Ultra"
                      fill
                      priority
                      sizes="280px"
                      className="object-contain drop-shadow-[0_30px_60px_rgba(0,0,0,0.55)]"
                    />
                  </div>
                </div>

                <div className="ps-alt-shot absolute left-1/2 top-1/2 h-44 w-32 -translate-x-1/2 -translate-y-1/2 [transform-style:preserve-3d]">
                  <Image
                    src="/phones/s25u.jpg"
                    alt="Samsung Galaxy S25 Ultra"
                    fill
                    sizes="128px"
                    className="object-contain drop-shadow-xl"
                  />
                </div>

                <div className="ps-buds-shot absolute left-1/2 top-1/2 h-36 w-40 -translate-x-1/2 -translate-y-1/2 [transform-style:preserve-3d]">
                  <Image
                    src="/phones/galaxy-buds.jpg"
                    alt="Galaxy Buds with S26 Ultra"
                    fill
                    sizes="160px"
                    className="rounded-2xl object-cover drop-shadow-xl"
                  />
                </div>

                <div className="ps-max-shot absolute left-1/2 top-1/2 h-52 w-36 -translate-x-1/2 -translate-y-1/2 [transform-style:preserve-3d]">
                  <Image
                    src="/phones/iphone-18-pro-max.jpg"
                    alt="iPhone 18 Pro Max"
                    fill
                    sizes="144px"
                    className="object-contain drop-shadow-xl"
                  />
                </div>
              </div>
            </div>
          </div>

          <div className="absolute bottom-8 left-1/2 z-20 flex -translate-x-1/2 gap-2" aria-hidden>
            {CHAPTERS.map((ch, i) => (
              <span
                key={ch.id}
                className={`h-1.5 w-8 rounded-full transition ${
                  active === i ? "bg-accent" : "bg-paper/25"
                }`}
              />
            ))}
          </div>
        </div>
      </div>
    </section>
  );
}
