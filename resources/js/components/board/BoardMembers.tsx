"use client";

import { useState } from "react";
import { motion, AnimatePresence } from "framer-motion";
import { X } from "lucide-react";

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
  const [selectedMember, setSelectedMember] = useState<BoardMember | null>(null);

  const handleMemberClick = (member: BoardMember) => {
    setSelectedMember(member);
  };

  const handleCloseDialog = () => {
    setSelectedMember(null);
  };

  return (
    <section className="py-16 lg:py-24 bg-gray-100">
      <div className="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div className="text-center mb-16">
          <h2 className="text-3xl lg:text-4xl font-bold text-gray-900 font-serif mb-4">
            Board of Directors
          </h2>
        </div>

        <div className="grid grid-cols-2 md:grid-cols-2 lg:grid-cols-3 gap-4 md:gap-8 lg:gap-8">
          {members.map((member) => (
            <motion.div
              layoutId={`card-${member.id}`}
              key={member.id}
              className="text-center cursor-pointer group relative"
              onClick={() => handleMemberClick(member)}
            >
              <motion.div 
                layoutId={`image-container-${member.id}`}
                className="relative w-full aspect-[9/10] mx-auto mb-4 md:mb-6 rounded-lg overflow-hidden bg-gray-200 border-1 border-gray-200 shadow-xl"
              >
                <motion.img
                  layoutId={`image-${member.id}`}
                  src={member.image}
                  alt={titleCaseName(member.name)}
                  className="w-full h-full object-cover object-top group-hover:scale-105 transition-transform duration-300"
                />
              </motion.div>
              <motion.div layoutId={`content-${member.id}`}>
                <h3 className="text-base md:text-xl font-bold text-gray-900 text-start md:text-center mb-2 group-hover:text-gray-700 transition-colors">
                  {titleCaseName(member.name)}
                </h3>
                <p className="text-sm md:text-base text-gray-600 font-medium text-start md:text-center italic">
                  {member.position}
                </p>
              </motion.div>
            </motion.div>
          ))}
        </div>
      </div>

      <AnimatePresence>
        {selectedMember && (
          <div className="fixed inset-0 z-50 flex items-center justify-center p-4 sm:p-6">
            <motion.div
              initial={{ opacity: 0 }}
              animate={{ opacity: 1 }}
              exit={{ opacity: 0 }}
              onClick={handleCloseDialog}
              className="fixed inset-0 bg-black/80 backdrop-blur-sm"
            />
            <motion.div
              layoutId={`card-${selectedMember.id}`}
              className="w-full max-w-6xl max-h-[90vh] bg-white rounded-lg shadow-2xl overflow-hidden relative z-10 flex flex-col"
            >
              <button
                onClick={handleCloseDialog}
                className="absolute right-4 top-4 z-20 rounded-full p-2 bg-white/50 hover:bg-white text-gray-900 transition-colors"
              >
                <X className="h-6 w-6" />
                <span className="sr-only">Close</span>
              </button>
              
              <div className="overflow-y-auto h-full">
                <div className="w-full">
                  <div className="flex flex-col md:flex-row items-start py-8 px-4 sm:py-12 sm:px-6 md:py-16 md:px-8 lg:px-12">
                    <div className="md:w-1/3 mb-6 md:mb-0 md:mr-12 flex-shrink-0">
                      <motion.div 
                        layoutId={`image-container-${selectedMember.id}`}
                        className="rounded-lg shadow-md w-full aspect-[14/15] overflow-hidden"
                      >
                        <motion.img
                          layoutId={`image-${selectedMember.id}`}
                          src={selectedMember.image}
                          alt={`Portrait of ${titleCaseName(selectedMember.name)}`}
                          className="w-full h-full object-cover object-top"
                        />
                      </motion.div>
                      {selectedMember.qualifications &&
                        selectedMember.qualifications.length > 0 && (
                          <motion.div 
                            initial={{ opacity: 0, y: 20 }}
                            animate={{ opacity: 1, y: 0 }}
                            transition={{ delay: 0.2 }}
                            className="mt-4 bg-gray-50 p-4 rounded-md hidden md:block"
                          >
                            <h3 className="text-base font-bold text-gray-900 mb-2">
                              QUALIFICATIONS
                            </h3>
                            <ul className="list-disc pl-5 text-sm text-gray-800 space-y-1">
                              {selectedMember.qualifications.map(
                                (qualification, index) => (
                                  <li key={index}>{qualification}</li>
                                )
                              )}
                            </ul>
                          </motion.div>
                        )}
                    </div>
                    <motion.div 
                      layoutId={`content-${selectedMember.id}`}
                      className="md:w-2/3"
                    >
                      <h1 className="text-2xl font-bold text-black tracking-wider">
                        {titleCaseName(selectedMember.name)}
                      </h1>
                      <h2 className="text-sm font-semibold text-primary-600 tracking-widest mt-2 uppercase">
                        {selectedMember.position}
                      </h2>
                      {selectedMember.qualifications &&
                        selectedMember.qualifications.length > 0 && (
                          <div className="mt-4 bg-gray-50 p-4 rounded-md md:hidden">
                            <h3 className="text-base font-bold text-gray-900 mb-2">
                              QUALIFICATIONS
                            </h3>
                            <ul className="list-disc pl-5 text-sm text-gray-800 space-y-1">
                              {selectedMember.qualifications.map(
                                (qualification, index) => (
                                  <li key={index}>{qualification}</li>
                                )
                              )}
                            </ul>
                          </div>
                        )}
                      <motion.div 
                        initial={{ opacity: 0 }}
                        animate={{ opacity: 1 }}
                        transition={{ delay: 0.1 }}
                        className="mt-6 text-gray-900 text-start space-y-4"
                      >
                        <div
                          dangerouslySetInnerHTML={{ __html: selectedMember.bio }}
                          className="prose prose-lg max-w-none"
                        />
                      </motion.div>
                    </motion.div>
                  </div>
                </div>
              </div>
            </motion.div>
          </div>
        )}
      </AnimatePresence>
    </section>
  );
}
