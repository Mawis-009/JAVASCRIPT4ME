#include <stdio.h>
#include <stdlib.h>
#include <math.h>

int main()
{
    int i, j, n;
    int request[50], visited[50] = {0};
    int current, move = 0;
    int min, index, distance;

    printf("Enter the current position: ");
    scanf("%d", &current);

    printf("Enter the number of requests: ");
    scanf("%d", &n);

    printf("Enter the request order:\n");
    for (i = 0; i < n; i++)
    {
        scanf("%d", &request[i]);
    }

    printf("%d", current);

    for (i = 0; i < n; i++)
    {
        min = 9999;

        for (j = 0; j < n; j++)
        {
            if (!visited[j])
            {
                distance = abs(current - request[j]);

                if (distance < min)
                {
                    min = distance;
                    index = j;
                }
            }
        }

        visited[index] = 1;
        move += min;
        current = request[index];

        printf(" -> %d", current);
    }

    printf("\n\nTotal head movement = %d", move);
    printf("\nAverage head movement = %.2f\n", (float)move / n);

    return 0;
}
