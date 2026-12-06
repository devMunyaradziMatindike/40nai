/** The 4onai name set as a logotype. Size it with a text-size class. */
export function Wordmark({ className = "" }: { className?: string }) {
  return <span className={`wordmark lowercase ${className}`}>4onai</span>;
}
