import { Head } from '@inertiajs/react';
import MainLayout from '@/Layouts/MainLayout';
import { BoardHero, BoardMembers } from "@/components/board";
import { BoardMember } from "@/components/board/BoardMembers";

interface Props {
    members: BoardMember[];
}

export default function BoardMembersPage({ members }: Props) {
  return (
    <MainLayout>
      <Head>
        <title>Board of Directors | TDC Ghana Ltd</title>
        <meta 
          name="description" 
          content="Meet the distinguished board of directors leading TDC Ghana Ltd towards excellence in real estate development and urban planning." 
        />
      </Head>
      
      <BoardHero />
      <BoardMembers members={members} />
    </MainLayout>
  );
}
