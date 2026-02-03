import { asset } from "@/Pages/utils";

export const Logo = () => {
  return (
    <div className="flex items-center gap-2">
      <img
        src={asset("/tdc_logo.png")}
        width={173}
        height={32}
        className="object-contain"
        alt="TDC Ghana Ltd Logo"
        role="presentation"
      />
    </div>
  );
}