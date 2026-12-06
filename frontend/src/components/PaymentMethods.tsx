import Image from "next/image";

const methods = [
  { name: "Visa", src: "/payments/visa.svg", wide: true },
  { name: "Mastercard", src: "/payments/mastercard.svg", wide: true },
  { name: "EcoCash", src: "/payments/ecocash.png", wide: true },
  { name: "O'mari", src: "/payments/omari.png", wide: false },
  { name: "InnBucks", src: "/payments/innbucks.png", wide: true },
  { name: "Cash on delivery", src: "/payments/cash.svg", wide: false },
] as const;

/** Landing-page strip of accepted payment methods with logos. */
export function PaymentMethods() {
  return (
    <section id="pay" className="section border-t border-ink-line bg-ink">
      <div className="wrap">
        <div className="mx-auto flex max-w-[476px] flex-col items-center gap-8 lg:max-w-[1320px] lg:flex-row lg:items-center lg:justify-center lg:gap-12">
          <div className="arrow-block w-full lg:flex-1">
            <h2 className="t-display-xl">Pay your way</h2>
            <p className="t-body-md mt-9">
              Visa, Mastercard, EcoCash, O&apos;mari, InnBucks or cash on delivery — depending on the
              order.
            </p>
          </div>

          <ul aria-label="Ways to pay" className="pay-methods">
            {methods.map((method) => (
              <li key={method.name} className="pay-method">
                <span className="pay-method-logo">
                  <Image
                    src={method.src}
                    alt=""
                    width={method.wide ? 120 : 64}
                    height={40}
                    className="h-8 w-auto object-contain"
                  />
                </span>
                <span className="pay-method-name">{method.name}</span>
              </li>
            ))}
          </ul>
        </div>
      </div>
    </section>
  );
}
