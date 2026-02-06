"use client";

import { Card, CardContent } from "@/components/ui/card";
import {
  Dialog,
  DialogContent,
  DialogHeader,
  DialogTitle,
  DialogDescription,
} from "@/components/ui/dialog";
import { useState } from "react";

export interface BoardMember {
  id: number;
  name: string;
  position: string;
  bio: string;
  image: string;
  qualifications?: string[];
}

// Normalize names to Title Case while preserving short acronyms (e.g., MP)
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

interface BoardMembersProps {
  members?: BoardMember[];
}

export default function BoardMembers({ members = [] }: BoardMembersProps) {
  // If no data passed, we don't show anything or show empty state
  // We removed the hardcoded fallback
  
  const [selectedMember, setSelectedMember] = useState<BoardMember | null>(
    null
  );

  const handleMemberClick = (member: BoardMember) => {
    setSelectedMember(member);
  };

  return (
    <section className="py-20 bg-gray-50">
      <div className="container mx-auto px-4">
        <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 max-w-7xl mx-auto">
          {members.map((member) => (
            <Card
              key={member.id}
              className="group hover:shadow-xl transition-all duration-300 border-none bg-white overflow-hidden cursor-pointer h-full flex flex-col"
              onClick={() => handleMemberClick(member)}
            >
              <div className="relative aspect-[4/5] overflow-hidden">
                <img
                  src={member.image}
                  alt={member.name}
                  className="w-full h-full object-cover object-center group-hover:scale-105 transition-transform duration-500"
                />
                <div className="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex flex-col justify-end p-6">
                  <p className="text-white text-sm font-medium transform translate-y-4 group-hover:translate-y-0 transition-transform duration-300">
                    Click to view details
                  </p>
                </div>
              </div>
              <CardContent className="p-6 text-center relative z-10 bg-white flex-grow flex flex-col justify-center">
                <h3 className="text-xl font-bold text-gray-900 mb-2 group-hover:text-primary transition-colors">
                  {titleCaseName(member.name)}
                </h3>
                <p className="text-primary font-medium text-sm uppercase tracking-wider">
                  {member.position}
                </p>
              </CardContent>
            </Card>
          ))}
        </div>

        <Dialog
          open={!!selectedMember}
          onOpenChange={(open) => !open && setSelectedMember(null)}
        >
          <DialogContent className="max-w-4xl max-h-[90vh] overflow-y-auto">
            <DialogHeader>
              <DialogTitle className="text-2xl font-bold text-gray-900">
                {selectedMember && titleCaseName(selectedMember.name)}
              </DialogTitle>
              <DialogDescription className="text-lg text-primary font-medium">
                {selectedMember?.position}
              </DialogDescription>
            </DialogHeader>

            {selectedMember && (
              <div className="mt-6 grid grid-cols-1 md:grid-cols-12 gap-8">
                <div className="md:col-span-5">
                  <div className="aspect-[3/4] rounded-lg overflow-hidden shadow-lg">
                    <img
                      src={selectedMember.image}
                      alt={selectedMember.name}
                      className="w-full h-full object-cover"
                    />
                  </div>

                  {selectedMember.qualifications &&
                    selectedMember.qualifications.length > 0 && (
                      <div className="mt-6 bg-gray-50 p-4 rounded-lg border border-gray-100">
                        <h4 className="font-semibold text-gray-900 mb-3 flex items-center">
                          <span className="w-1 h-6 bg-primary mr-2 rounded-full"></span>
                          Qualifications
                        </h4>
                        <ul className="space-y-2">
                          {selectedMember.qualifications.map((qual, idx) => (
                            <li
                              key={idx}
                              className="text-sm text-gray-600 flex items-start"
                            >
                              <span className="mr-2 text-primary">•</span>
                              <span>{qual}</span>
                            </li>
                          ))}
                        </ul>
                      </div>
                    )}
                </div>

                <div className="md:col-span-7 space-y-4">
                  <div
                    className="prose prose-lg max-w-none text-gray-600 leading-relaxed"
                    dangerouslySetInnerHTML={{ __html: selectedMember.bio }}
                  />
                </div>
              </div>
            )}
          </DialogContent>
        </Dialog>
      </div>
    </section>
  );
}
