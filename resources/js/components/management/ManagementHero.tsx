import { asset } from "@/Pages/utils";

export default function ManagementHero() {
  return (
    <section className="relative overflow-hidden">
      {/* Background Image */}
      <div className="absolute inset-0">
        <img
          src={asset("/bg-primary.jpg")}
          alt="TDC Ghana Management Team"
          className="absolute inset-0 w-full h-full object-cover object-center"
        />
        {/* Gradient Overlay */}
        <div className="absolute inset-0 bg-linear-to-b from-black/0 via-black/5 to-black/60"></div>
      </div>
      
      {/* Content */}
      <div className="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex items-end h-[30vh] md:h-[43vh]">
        <div className="text-center mb-8 w-full">
        </div>
      </div>
    </section>
  );
}