import { useState } from "react";
import { Card } from "@/components/ui/card";
import {
  Dialog,
  DialogContent,
  DialogHeader,
  DialogTitle,
  DialogDescription,
} from "@/components/ui/dialog";
import { asset } from "@/Pages/utils";

interface ManagementMember {
  id: number;
  name: string;
  position: string;
  bio: string;
  image: string;
  qualifications?: string[];
}

interface Props {
  members: ManagementMember[];
}

// Ensure member names render in Title Case, not ALL CAPS
function titleCaseName(name: string): string {
  return name
    .split(" ")
    .map((part) => {
      if (!part) return part;
      const leadingMatch = part.match(/^[\(\"\']+/);
      const trailingMatch = part.match(/[\)\"\'\.,]+$/);
      const leading = leadingMatch ? leadingMatch[0] : "";
      const trailing = trailingMatch ? trailingMatch[0] : "";
      const core = part.slice(leading.length, part.length - trailing.length);

      const lettersOnly = core.replace(/[^A-Za-z]/g, "");
      const isAllCapsShort =
        lettersOnly.length > 0 &&
        lettersOnly === lettersOnly.toUpperCase() &&
        lettersOnly.length <= 4;

      const titledCore = isAllCapsShort
        ? core.toUpperCase()
        : core
            .split("-")
            .map((seg) =>
              seg ? seg.charAt(0).toUpperCase() + seg.slice(1).toLowerCase() : seg
            )
            .join("-");

      return `${leading}${titledCore}${trailing}`;
    })
    .join(" ");
}

export default function ManagementMembers({ members }: Props) {
  const [selectedMember, setSelectedMember] = useState<ManagementMember | null>(null);

  return (
    <section className="py-16 md:py-24 bg-gray-50">
      <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
          {members.map((member) => (
            <Card
              key={member.id}
              className="overflow-hidden hover:shadow-xl transition-shadow duration-300 bg-white border-0 group cursor-pointer"
              onClick={() => setSelectedMember(member)}
            >
              <div className="relative aspect-3/4 w-full overflow-hidden">
                <img
                  src={member.image}
                  alt={member.name}
                  className="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
                />
                <div className="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent opacity-80 group-hover:opacity-90 transition-opacity" />
                <div className="absolute bottom-0 left-0 right-0 p-6 text-white transform translate-y-2 group-hover:translate-y-0 transition-transform duration-300">
                  <h3 className="text-xl font-bold mb-1 font-serif">
                    {titleCaseName(member.name)}
                  </h3>
                  <p className="text-sm font-medium text-primary-200/90 tracking-wide uppercase">
                    {member.position}
                  </p>
                </div>
              </div>
            </Card>
          ))}
        </div>
      </div>

      <Dialog open={!!selectedMember} onOpenChange={() => setSelectedMember(null)}>
        <DialogContent className="max-w-4xl max-h-[90vh] overflow-y-auto p-0 gap-0">
          {selectedMember && (
            <div className="flex flex-col md:flex-row">
              <div className="w-full md:w-2/5 relative h-64 md:h-auto">
                <img
                  src={selectedMember.image}
                  alt={selectedMember.name}
                  className="w-full h-full object-cover absolute inset-0"
                />
              </div>
              <div className="w-full md:w-3/5 p-8 md:p-10 bg-white">
                <DialogHeader className="mb-6 text-left">
                  <DialogTitle className="text-3xl font-bold font-serif text-gray-900 mb-2">
                    {titleCaseName(selectedMember.name)}
                  </DialogTitle>
                  <DialogDescription className="text-lg font-medium text-primary-600 uppercase tracking-wide">
                    {selectedMember.position}
                  </DialogDescription>
                </DialogHeader>

                <div className="prose prose-lg max-w-none text-gray-600">
                  <div
                    dangerouslySetInnerHTML={{ __html: selectedMember.bio }}
                    className="mb-8 leading-relaxed"
                  />

                  {selectedMember.qualifications &&
                    selectedMember.qualifications.length > 0 && (
                      <div className="mt-8 pt-8 border-t border-gray-100">
                        <h4 className="text-lg font-bold text-gray-900 mb-4 font-serif">
                          Qualifications & Education
                        </h4>
                        <ul className="space-y-3">
                          {selectedMember.qualifications.map((qual, index) => (
                            <li key={index} className="flex items-start">
                              <span className="mr-3 mt-1.5 h-2 w-2 rounded-full bg-primary-500 shrink-0" />
                              <span className="text-gray-700">{qual}</span>
                            </li>
                          ))}
                        </ul>
                      </div>
                    )}
                </div>
              </div>
            </div>
          )}
        </DialogContent>
      </Dialog>
    </section>
  );
}
