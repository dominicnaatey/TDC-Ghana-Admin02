"use client"

import React, { useState } from "react"
import { MapPin, X, ChevronRight, Briefcase, Calendar } from "lucide-react"
import { Select, SelectTrigger, SelectContent, SelectItem, SelectValue } from "@/components/ui/select"

interface Job {
  id: number
  title: string
  company: string
  location: string
  type: string
  department: string
  reportsTo: string
  deadline: string
  summary: string
  responsibilities: string[]
  qualifications: string[]
  competencies: string[]
  applySubject: string
}

const jobs: Job[] = [
  {
    id: 1,
    title: "Head of Engineering Department",
    company: "TDC Ghana Ltd",
    location: "Tema, Ghana",
    type: "Full-time",
    department: "Engineering",
    reportsTo: "GM Operations",
    deadline: "4th January 2027",
    summary:
      "TDC Ghana Ltd is seeking a highly competent and results-oriented professional to head its Engineering Department. The Head of Engineering Department will provide strategic, technical and administrative leadership for the Company's engineering and project delivery functions, coordinating housing, infrastructure and development projects.",
    responsibilities: [
      "Provide strategic leadership and direction for the Engineering Department in line with the Company's corporate objectives.",
      "Lead and coordinate all engineering and technical functions relating to the planning, design, development and implementation of the Company's projects.",
      "Oversee Civil Engineering, Structural Engineering, Electrical and Mechanical Engineering, Quantity Surveying, Architecture and Project Management.",
      "Ensure effective integration and coordination of all professional disciplines throughout the project life cycle.",
      "Oversee the preparation, review and approval of engineering designs, technical specifications, cost estimates, bills of quantities and project documentation.",
      "Ensure effective project management, monitoring and supervision to achieve approved project scope, quality standards, budgets and timelines.",
      "Provide technical and professional advice to Management on engineering and infrastructure development matters.",
      "Establish and implement appropriate engineering standards, policies, procedures and quality assurance systems.",
      "Oversee project cost management, contract administration and efficient utilization of project resources.",
      "Monitor project progress and prepare consolidated reports on project status, expenditure, schedules, risks, quality and performance.",
      "Coordinate the activities of consultants, contractors and other project stakeholders.",
      "Lead, supervise, mentor and develop departmental personnel.",
    ],
    qualifications: [
      "Minimum of a Master's Degree in Civil Engineering, Structural Engineering or another relevant Engineering discipline from a recognised university.",
      "A Bachelor's Degree in Engineering or an equivalent relevant professional qualification.",
      "Professional registration or membership with a recognised engineering professional body. Membership of the Ghana Institution of Engineering (GhIE) will be an advantage.",
      "Minimum of ten (10) years of relevant post-qualification working experience in engineering and infrastructure development.",
      "Substantial experience managing and coordinating multidisciplinary engineering and infrastructure projects.",
      "Experience in housing, estate infrastructure and large-scale development projects will be an added advantage.",
    ],
    competencies: [
      "Strong strategic leadership and departmental management capabilities.",
      "Excellent knowledge of civil, structural, electrical and mechanical engineering principles.",
      "Strong project management and coordination skills.",
      "Sound knowledge of quantity surveying, cost management and contract administration.",
      "Excellent analytical, problem-solving and decision-making skills.",
      "High standards of integrity, professionalism, accountability and results orientation.",
    ],
    applySubject: "Application – Head of Engineering Department",
  },
  {
    id: 2,
    title: "Head of Procurement",
    company: "TDC Ghana Ltd",
    location: "Tema, Ghana",
    type: "Full-time",
    department: "Procurement",
    reportsTo: "Managing Director",
    deadline: "4th January 2027",
    summary:
      "The Head of Procurement will provide strategic leadership and direction for the Company's procurement and supply chain management function, ensuring timely, transparent, cost-effective and efficient acquisition of goods, works and services in support of the Company's strategic and operational objectives.",
    responsibilities: [
      "Develop and implement procurement policies, strategies and annual procurement plans aligned with corporate objectives.",
      "Provide leadership and oversight for all procurement activities, ensuring compliance with the Public Procurement Act, 2003 (Act 663), as amended.",
      "Oversee procurement processes for construction projects, infrastructure development, consultancy services, goods and general services.",
      "Ensure transparency, competitiveness, fairness and value for money in all procurement transactions.",
      "Lead the preparation and management of tender documents, requests for quotations and proposals.",
      "Coordinate the evaluation of tenders and proposals and make recommendations for contract awards.",
      "Negotiate favorable contractual terms and conditions with suppliers, contractors and service providers.",
      "Monitor supplier and contractor performance to ensure compliance with contractual obligations and delivery schedules.",
      "Establish and maintain an effective supplier database and strategic supplier relationships.",
      "Manage procurement budgets and expenditure while identifying opportunities for cost savings.",
      "Identify and mitigate procurement-related risks, including fraud, conflicts of interest and supply chain disruptions.",
      "Supervise, mentor and develop procurement staff.",
    ],
    qualifications: [
      "A Master's degree in Procurement and Supply Chain Management or a related discipline.",
      "A minimum of a Bachelor's degree in Procurement and Supply Chain Management or a relevant field.",
      "Membership of the Chartered Institute of Procurement & Supply (CIPS) or an equivalent professional institution will be an advantage.",
      "A minimum of ten (10) years' relevant working experience, with at least five (5) years in a senior management or leadership position.",
      "Demonstrable experience managing complex procurement activities, preferably within real estate, construction, infrastructure or the public sector.",
      "Strong knowledge of Ghana's public procurement laws, regulations and procedures.",
    ],
    competencies: [
      "Strong strategic leadership and management capabilities.",
      "Excellent negotiation and contract management skills.",
      "In-depth knowledge of procurement and supply chain management principles.",
      "Strong financial management, budgeting and analytical skills.",
      "High ethical standards, integrity, accountability and transparency.",
      "Proficiency in Microsoft Office applications and electronic procurement systems.",
    ],
    applySubject: "Application – Head of Procurement",
  },
  {
    id: 3,
    title: "Head of Facilities Management",
    company: "TDC Ghana Ltd",
    location: "Tema, Ghana",
    type: "Full-time",
    department: "Facilities Management",
    reportsTo: "Managing Director",
    deadline: "4th January 2027",
    summary:
      "The Job Holder will oversee the management, maintenance, and operation of all company-owned facilities and ensure that all properties and infrastructure are safe, functional, cost-effective, and maintained to the highest standards while supporting the organization's operational objectives.",
    responsibilities: [
      "Develop and implement comprehensive facilities management strategies for all TDC Ghana Ltd properties.",
      "Plan, coordinate, and supervise preventive and corrective maintenance of buildings, offices, warehouses, roads, utilities, and other infrastructure.",
      "Manage service providers, contractors, and maintenance personnel to ensure quality service delivery.",
      "Prepare and manage facilities maintenance budgets and control operational costs.",
      "Ensure compliance with all health, safety, environmental, and statutory regulations.",
      "Conduct regular inspections of company facilities and implement improvement plans.",
      "Oversee utilities management, including electricity, water, waste management, and security services.",
      "Coordinate renovations, repairs, refurbishment projects, and space planning.",
      "Develop maintenance schedules and asset management plans.",
      "Ensure emergency preparedness and business continuity for all facilities.",
      "Prepare reports on facilities performance, maintenance activities, and capital improvement projects.",
      "Support procurement activities related to facilities management and maintenance services.",
    ],
    qualifications: [
      "Bachelor's degree in Facilities Management, Real Estates, Land Economy, Estate Management, Engineering or a related discipline.",
      "Professional certification in Facilities Management or Project Management.",
      "Minimum of 8 years' relevant experience, with at least 6 years in a managerial role.",
      "Strong knowledge of building systems, maintenance management, health and safety regulations, and contract administration.",
      "Excellent leadership, communication, negotiation, and organizational skills.",
      "Proficiency in Microsoft Office Suite and facilities management software.",
    ],
    competencies: [
      "Strategic planning and problem-solving.",
      "Leadership and team management.",
      "Project management.",
      "Contract and vendor management.",
      "Risk management and decision-making.",
      "Excellent interpersonal and communication skills.",
      "High level of integrity and professionalism.",
    ],
    applySubject: "Application – Head of Facilities Management Department",
  },
  {
    id: 4,
    title: "Transport Supervisor",
    company: "TDC Ghana Ltd",
    location: "Tema, Ghana",
    type: "Full-time",
    department: "Administration",
    reportsTo: "Head of HR/Administration",
    deadline: "4th January 2027",
    summary:
      "We are seeking a dedicated and experienced Transport Supervisor to oversee and manage the company's fleet operations. The successful candidate will ensure efficient, safe, and cost-effective transportation services to support operational and project needs across all TDC locations.",
    responsibilities: [
      "Supervise daily transport operations, including vehicle allocation and driver scheduling.",
      "Ensure all company vehicles are properly maintained, serviced, and roadworthy.",
      "Monitor fuel usage, vehicle logs, and operational costs.",
      "Enforce compliance with road safety regulations and company transport policies.",
      "Manage and supervise drivers, including performance monitoring and training.",
      "Investigate and report accidents, incidents, and vehicle damages.",
      "Coordinate transportation support for project sites and regional offices.",
      "Maintain accurate transport and fleet records.",
      "Liaise with service providers, mechanics, and regulatory authorities.",
    ],
    qualifications: [
      "Bachelor's degree in Logistics, Transport Management, Mechanical Engineering, or related field.",
      "Minimum of 5 years' experience in fleet or transport supervision.",
      "Strong knowledge of vehicle maintenance and fleet management systems.",
      "Good understanding of Ghana road safety regulations and transport compliance.",
      "Excellent organizational and supervisory skills.",
      "Proficiency in Microsoft Office applications.",
      "Valid driver's license is required.",
    ],
    competencies: [
      "Leadership and team management.",
      "Attention to detail.",
      "Problem-solving and decision-making.",
      "Cost control and efficiency management.",
      "Strong communication skills.",
    ],
    applySubject: "Application – Transport Supervisor",
  },
]

const departments = ["All Departments", "Engineering", "Procurement", "Facilities Management", "Administration"]

export default function JobOpeningsClient() {
  const [query, setQuery] = useState("")
  const [selectedDepartment, setSelectedDepartment] = useState("")
  const [selectedJob, setSelectedJob] = useState<Job | null>(null)

  const filteredJobs = jobs.filter(
    (job) =>
      (job.title.toLowerCase().includes(query.toLowerCase()) ||
        job.department.toLowerCase().includes(query.toLowerCase()) ||
        job.location.toLowerCase().includes(query.toLowerCase())) &&
      (selectedDepartment && selectedDepartment !== "All Departments" ? job.department === selectedDepartment : true)
  )

  return (
    <section className="w-full py-16 md:py-20 lg:py-24 px-6 sm:px-10 lg:px-20 bg-gray-100">
      <div className="max-w-7xl mx-auto">
        {/* Header */}
        <h2 className="text-3xl font-bold text-center mb-4 text-text-gray">
          Explore Open Positions
        </h2>
        <p className="text-center text-gray-500 mb-10">
          Join TDC Ghana Ltd and help build Ghana's future.
        </p>

        {/* Search + Filters */}
        <div className="bg-white p-4 rounded-xl shadow-sm mb-8">
          <div className="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div className="md:col-span-2">
              <input
                type="text"
                placeholder="Search by job title, department, or location"
                value={query}
                onChange={(e) => setQuery(e.target.value)}
                className="form-input w-full border-none bg-gray-200/80 h-12 px-4 rounded-lg text-sm text-text-gray focus:outline-none focus:ring-2 focus:ring-primary-blue/50"
              />
            </div>
            <button
              onClick={() => {}}
              className="w-full h-12 px-5 bg-primary text-primary-foreground text-base font-bold rounded-lg hover:bg-primary/90 transition"
            >
              Search
            </button>
          </div>

          <div className="flex gap-3 pt-4 overflow-x-auto">
            <Select value={selectedDepartment} onValueChange={setSelectedDepartment}>
              <SelectTrigger size="sm" className="bg-white rounded-full">
                <SelectValue placeholder="Department" />
              </SelectTrigger>
              <SelectContent>
                {departments.map((d) => (
                  <SelectItem key={d} value={d}>{d}</SelectItem>
                ))}
              </SelectContent>
            </Select>
          </div>
        </div>

        {/* Job Cards */}
        {filteredJobs.length > 0 ? (
          <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-2 gap-6">
            {filteredJobs.map((job) => (
              <div
                key={job.id}
                className="bg-white p-6 rounded-xl border border-border-gray shadow-sm hover:shadow-lg transition-shadow flex flex-col justify-between"
              >
                <div>
                  <div className="flex items-start justify-between gap-2">
                    <h3 className="text-lg font-bold text-text-gray leading-snug">{job.title}</h3>
                    <span className="shrink-0 text-xs font-semibold bg-green-100 text-green-700 px-2 py-1 rounded-full">
                      {job.type}
                    </span>
                  </div>
                  <p className="text-gray-500 text-sm mt-1">{job.company}</p>

                  <div className="flex flex-wrap gap-4 mt-4 text-sm text-gray-500">
                    <span className="flex items-center gap-1">
                      <MapPin className="w-4 h-4" /> {job.location}
                    </span>
                    <span className="flex items-center gap-1">
                      <Briefcase className="w-4 h-4" /> {job.department}
                    </span>
                    <span className="flex items-center gap-1">
                      <Calendar className="w-4 h-4" /> Deadline: {job.deadline}
                    </span>
                  </div>

                  <p className="text-sm text-gray-600 mt-4 line-clamp-3">{job.summary}</p>
                </div>

                <div className="flex gap-3 mt-6">
                  <button
                    onClick={() => setSelectedJob(job)}
                    className="flex-1 h-10 px-4 border border-primary text-primary text-sm font-semibold rounded-lg hover:bg-primary/5 transition flex items-center justify-center gap-1"
                  >
                    View Details <ChevronRight className="w-4 h-4" />
                  </button>
                  <a
                    href={`mailto:recruitment@tdc.gov.gh?subject=${encodeURIComponent(job.applySubject)}`}
                    className="flex-1 h-10 px-4 bg-primary text-primary-foreground text-sm font-semibold rounded-lg hover:bg-primary/90 transition flex items-center justify-center"
                  >
                    Apply Now
                  </a>
                </div>
              </div>
            ))}
          </div>
        ) : (
          <p className="text-center text-gray-500 mt-8">No matching jobs found.</p>
        )}
      </div>

      {/* Job Detail Modal */}
      {selectedJob && (
        <div
          className="fixed inset-0 z-50 flex items-center justify-center bg-black/50 px-4 py-8"
          onClick={() => setSelectedJob(null)}
        >
          <div
            className="bg-white rounded-2xl shadow-2xl max-w-2xl w-full max-h-[90vh] overflow-y-auto"
            onClick={(e) => e.stopPropagation()}
          >
            {/* Modal Header */}
            <div className="sticky top-0 bg-white border-b border-gray-100 px-6 py-4 flex items-start justify-between gap-4 rounded-t-2xl">
              <div>
                <h2 className="text-xl font-bold text-text-gray">{selectedJob.title}</h2>
                <p className="text-sm text-gray-500 mt-0.5">{selectedJob.company} · {selectedJob.location}</p>
              </div>
              <button
                onClick={() => setSelectedJob(null)}
                className="shrink-0 p-1.5 rounded-full hover:bg-gray-100 transition"
              >
                <X className="w-5 h-5 text-gray-500" />
              </button>
            </div>

            <div className="px-6 py-5 space-y-6">
              {/* Meta */}
              <div className="flex flex-wrap gap-3 text-sm">
                <span className="bg-green-100 text-green-700 font-semibold px-3 py-1 rounded-full">{selectedJob.type}</span>
                <span className="bg-blue-50 text-blue-700 font-semibold px-3 py-1 rounded-full">{selectedJob.department}</span>
                <span className="bg-gray-100 text-gray-600 px-3 py-1 rounded-full">Reports to: {selectedJob.reportsTo}</span>
                <span className="bg-orange-50 text-orange-700 px-3 py-1 rounded-full font-semibold">Deadline: {selectedJob.deadline}</span>
              </div>

              {/* Summary */}
              <div>
                <h3 className="font-bold text-text-gray mb-2">Job Summary</h3>
                <p className="text-sm text-gray-600 leading-relaxed">{selectedJob.summary}</p>
              </div>

              {/* Responsibilities */}
              <div>
                <h3 className="font-bold text-text-gray mb-2">Key Responsibilities</h3>
                <ul className="space-y-2">
                  {selectedJob.responsibilities.map((r, i) => (
                    <li key={i} className="flex gap-2 text-sm text-gray-600">
                      <span className="shrink-0 mt-1 w-1.5 h-1.5 rounded-full bg-primary"></span>
                      {r}
                    </li>
                  ))}
                </ul>
              </div>

              {/* Qualifications */}
              <div>
                <h3 className="font-bold text-text-gray mb-2">Qualifications & Experience</h3>
                <ul className="space-y-2">
                  {selectedJob.qualifications.map((q, i) => (
                    <li key={i} className="flex gap-2 text-sm text-gray-600">
                      <span className="shrink-0 mt-1 w-1.5 h-1.5 rounded-full bg-primary"></span>
                      {q}
                    </li>
                  ))}
                </ul>
              </div>

              {/* Competencies */}
              <div>
                <h3 className="font-bold text-text-gray mb-2">Key Competencies</h3>
                <ul className="space-y-2">
                  {selectedJob.competencies.map((c, i) => (
                    <li key={i} className="flex gap-2 text-sm text-gray-600">
                      <span className="shrink-0 mt-1 w-1.5 h-1.5 rounded-full bg-primary"></span>
                      {c}
                    </li>
                  ))}
                </ul>
              </div>

              {/* How to Apply */}
              <div className="bg-gray-50 rounded-xl p-4 text-sm text-gray-600 space-y-1">
                <p className="font-bold text-text-gray">How to Apply</p>
                <p>Send your CV and cover letter to <a href={`mailto:recruitment@tdc.gov.gh?subject=${encodeURIComponent(selectedJob.applySubject)}`} className="text-primary font-semibold hover:underline">recruitment@tdc.gov.gh</a></p>
                <p>Subject line: <span className="italic">{selectedJob.applySubject}</span></p>
                <p className="text-xs text-gray-400 pt-1">Only candidates who meet the specified requirements will be considered and shortlisted.</p>
              </div>
            </div>

            {/* Modal Footer */}
            <div className="sticky bottom-0 bg-white border-t border-gray-100 px-6 py-4 rounded-b-2xl">
              <a
                href={`mailto:recruitment@tdc.gov.gh?subject=${encodeURIComponent(selectedJob.applySubject)}`}
                className="w-full h-11 flex items-center justify-center bg-primary text-primary-foreground font-bold rounded-lg hover:bg-primary/90 transition"
              >
                Apply for this Position
              </a>
            </div>
          </div>
        </div>
      )}
    </section>
  )
}
