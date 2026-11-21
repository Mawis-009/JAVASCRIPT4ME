import java.util.Scanner;

public class TicTacToe {

    static Scanner sc = new Scanner(System.in);
    static int[][] game = new int[3][3];

    static void playerTurn(int value) {
        System.out.print("Enter position (1-9): ");
        int choice = sc.nextInt();

        switch (choice) {
            case 1 -> game[0][0] = value;
            case 2 -> game[0][1] = value;
            case 3 -> game[0][2] = value;
            case 4 -> game[1][0] = value;
            case 5 -> game[1][1] = value;
            case 6 -> game[1][2] = value;
            case 7 -> game[2][0] = value;
            case 8 -> game[2][1] = value;
            case 9 -> game[2][2] = value;
        }
    }

    public static void main(String[] args) {

        playerTurn(6); // Player 1
        playerTurn(9); // Player 2

        for (int[] row : game) {
            for (int cell : row) {
                System.out.print(cell + " ");
            }
            System.out.println();
        }
    }
}